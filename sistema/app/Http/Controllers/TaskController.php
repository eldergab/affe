<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Task;
use App\Models\TaskRun;
use App\Services\ClaudeClient;
use App\Services\GeminiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class TaskController extends Controller
{
    // Estados em que a tarefa pode ser corrigida (inclui as concluídas).
    private const STATUS_EDITAVEIS = ['rascunho', 'aguardando_aprovacao', 'aprovada', 'rejeitada', 'concluida'];

    public function index()
    {
        $tasks = auth()->user()->tasks()->with(['project', 'agent'])->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $projects = auth()->user()->projects()->orderBy('name')->get();
        $agents = auth()->user()->agents()->where('is_active', true)->orderBy('name')->get();
        return view('tasks.create', compact('projects', 'agents'));
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;

        $data = $request->validate([
            'project_id' => ['required', Rule::exists('projects', 'id')->where('user_id', $userId)],
            'agent_id' => ['nullable', Rule::exists('agents', 'id')->where('user_id', $userId)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $request->user()->tasks()->create($data);

        return redirect()->route('tasks.index')->with('status', 'Tarefa criada.');
    }

    public function show(Task $task)
    {
        $this->autorizarExecucao($task);

        $task->load(['project', 'agent', 'originTask.agent', 'nextTask', 'nextAgent']);
        $prompt = $task->buildPrompt();
        $runs = $task->runs()->latest()->limit(10)->get();
        $agents = auth()->user()->agents()->where('is_active', true)->orderBy('name')->get();

        return view('tasks.show', compact('task', 'prompt', 'runs', 'agents'));
    }

    public function run(Task $task)
    {
        $this->autorizarExecucao($task);
        $task->load(['project', 'agent']);

        $agente = $task->agent;
        $provider = $agente?->provider;

        $cliente = match ($provider) {
            'anthropic' => app(ClaudeClient::class),
            'google' => app(GeminiClient::class),
            default => null,
        };

        if (! $agente || ! $agente->is_active || ! $cliente) {
            return back()->with('error', "Esta tarefa precisa de um agente ativo do Claude (Anthropic) ou do Gemini (Google) para a execu\u{00E7}\u{00E3}o autom\u{00E1}tica.");
        }

        $limite = (int) config('ia.max_runs_per_day');
        $hoje = TaskRun::where('user_id', auth()->id())
            ->where('created_at', '>=', now()->startOfDay())
            ->count();

        if ($hoje >= $limite) {
            return back()->with('error', "Limite di\u{00E1}rio de execu\u{00E7}\u{00F5}es atingido (" . $limite . ").");
        }

        set_time_limit(240);

        try {
            $r = $cliente->send($task->buildPrompt(), $agente->model ?: null);
        } catch (RuntimeException $e) {
            return $this->registrarErro($task, $provider, $e->getMessage());
        } catch (\Throwable $e) {
            return $this->registrarErro($task, $provider, "Falha de conex\u{00E3}o com a API: " . \Illuminate\Support\Str::limit($e->getMessage(), 300));
        }

        TaskRun::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'provider' => $provider,
            'model' => $r['model'],
            'status' => 'sucesso',
            'input_tokens' => $r['input_tokens'],
            'output_tokens' => $r['output_tokens'],
            'response' => $r['text'],
        ]);

        $task->result = $r['text'];
        $task->status = 'concluida';
        $task->completed_at = now();
        $task->save();

        $nome = $provider === 'google' ? 'Gemini' : 'Claude';

        return redirect()->route('tasks.show', $task)->with('status', 'Executado pelo ' . $nome . '.');
    }

    // Corrige título, descrição e agente (a situação não muda ao editar).
    public function edit(Task $task)
    {
        $this->autorizarEdicao($task);

        $task->load(['project', 'originTask']);

        // Agentes ativos (mais o atual, mesmo que esteja inativo).
        $agents = auth()->user()->agents()
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $task->agent_id))
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'agents'));
    }

    public function update(Request $request, Task $task)
    {
        $this->autorizarEdicao($task);

        $userId = $request->user()->id;

        $data = $request->validate([
            'agent_id' => ['nullable', Rule::exists('agents', 'id')->where('user_id', $userId)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $task->fill($data)->save();

        $destino = in_array($task->status, ['aprovada', 'concluida'], true)
            ? redirect()->route('tasks.show', $task)
            : redirect()->route('tasks.index');

        return $destino->with('status', 'Tarefa atualizada.');
    }

    // Salva (ou corrige) o resultado. Funciona também depois de encaminhada.
    public function saveResult(Request $request, Task $task)
    {
        $this->autorizarExecucao($task);

        $data = $request->validate([
            'result' => ['required', 'string', 'max:100000'],
        ]);

        $task->result = $data['result'];
        $task->status = 'concluida';
        // Mantém a data original de conclusão ao corrigir o resultado.
        $task->completed_at = $task->completed_at ?? now();
        $task->save();

        return redirect()->route('tasks.show', $task)->with('status', 'Resultado salvo.');
    }

    // Passagem de bastão: salva o resultado, conclui esta tarefa e cria a próxima etapa
    // (como rascunho, para passar pela aprovação) ou finaliza o projeto.
    // Serve também para CORRIGIR um encaminhamento já feito: se a etapa seguinte ainda não
    // foi concluída, ela é atualizada no lugar (sem duplicar); se foi removida, uma nova é criada.
    public function handoff(Request $request, Task $task)
    {
        $this->autorizarExecucao($task);

        $task->load(['project', 'nextTask', 'nextAgent']);
        $existente = $task->nextTask;

        if ($existente && $existente->status === 'concluida') {
            return back()->with('error', 'A etapa seguinte já foi concluída; o encaminhamento não pode mais ser alterado.');
        }

        $userId = $request->user()->id;
        $concluir = $request->input('next_agent_id') === 'concluir';

        if ($concluir && $existente) {
            return back()->withInput()->with('error', 'Já existe uma etapa seguinte criada. Para concluir o projeto sem ela, remova-a antes na lista de tarefas.');
        }

        $data = $request->validate(
            [
                'result' => ['required', 'string', 'max:100000'],
                'next_agent_id' => [
                    'required',
                    Rule::when(! $concluir, [
                        Rule::exists('agents', 'id')->where('user_id', $userId)->where('is_active', true),
                    ]),
                ],
                'next_instruction' => [Rule::requiredIf(! $concluir), 'nullable', 'string', 'max:5000'],
            ],
            [
                'result.required' => 'Escreva ou cole o resultado antes de encaminhar.',
                'next_agent_id.required' => 'Escolha o próximo agente ou "Concluir projeto".',
                'next_agent_id.exists' => 'Agente inválido ou inativo.',
                'next_instruction.required' => 'Escreva a instrução para o próximo agente.',
                'max' => 'O texto passou do tamanho máximo permitido.',
            ]
        );

        // Título automático da etapa seguinte antes da alteração (para só renomear se ainda for o automático).
        $tituloAntigo = $task->nextAgent
            ? Str::limit('Etapa ' . $task->nextAgent->name . ' - ' . $task->project->name, 255, '')
            : null;

        // Tudo ou nada: concluir esta tarefa, criar/atualizar a próxima e/ou finalizar o projeto.
        $resultado = DB::transaction(function () use ($task, $data, $concluir, $existente, $tituloAntigo) {
            $task->result = $data['result'];
            $task->status = 'concluida';
            $task->completed_at = $task->completed_at ?? now();
            $task->next_agent_id = $concluir ? null : (int) $data['next_agent_id'];
            $task->next_instruction = $data['next_instruction'] ?? null;
            $task->handed_off_at = now();
            $task->save();

            if ($concluir) {
                $task->project->update(['status' => 'finalizado']);

                return null;
            }

            $agente = Agent::findOrFail($data['next_agent_id']);
            $titulo = Str::limit('Etapa ' . $agente->name . ' - ' . $task->project->name, 255, '');

            // Correção de um encaminhamento: atualiza a etapa seguinte que já existe.
            if ($existente) {
                $existente->agent_id = $agente->id;
                $existente->description = $data['next_instruction'];
                if ($existente->title === $tituloAntigo) {
                    $existente->title = $titulo;
                }
                $existente->save();

                return $existente;
            }

            $nova = new Task([
                'project_id' => $task->project_id,
                'agent_id' => $agente->id,
                'title' => $titulo,
                'description' => $data['next_instruction'],
            ]);
            $nova->user_id = $task->user_id;
            $nova->origin_task_id = $task->id;
            $nova->status = 'rascunho';
            $nova->save();

            return $nova;
        });

        if (! $resultado) {
            return redirect()->route('tasks.show', $task)->with('status', 'Projeto marcado como finalizado.');
        }

        if ($existente) {
            return redirect()->route('tasks.show', $task)->with(
                'status',
                'Encaminhamento atualizado. A etapa "' . $resultado->title . '" foi corrigida.'
            );
        }

        return redirect()->route('tasks.index')->with(
            'status',
            'Tarefa encaminhada. A etapa "' . $resultado->title . '" foi criada como rascunho: envie para aprovação quando estiver pronta.'
        );
    }

    public function submit(Task $task)
    {
        return $this->transicao($task, 'rascunho', 'aguardando_aprovacao', "Tarefa enviada para aprova\u{00E7}\u{00E3}o.");
    }

    public function approve(Task $task)
    {
        return $this->transicao($task, 'aguardando_aprovacao', 'aprovada', 'Tarefa aprovada.');
    }

    public function reject(Task $task)
    {
        return $this->transicao($task, 'aguardando_aprovacao', 'rejeitada', 'Tarefa rejeitada.');
    }

    public function destroy(Task $task)
    {
        abort_unless($task->user_id === auth()->id(), 403);
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Tarefa removida.');
    }

    private function registrarErro(Task $task, string $provider, string $mensagem)
    {
        TaskRun::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'provider' => $provider,
            'model' => $task->agent?->model,
            'status' => 'erro',
            'error' => $mensagem,
        ]);

        return redirect()->route('tasks.show', $task)->with('error', $mensagem);
    }

    private function autorizarExecucao(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
        abort_unless(in_array($task->status, ['aprovada', 'concluida'], true), 403);
    }

    private function autorizarEdicao(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
        abort_unless(in_array($task->status, self::STATUS_EDITAVEIS, true), 403);
    }

    private function transicao(Task $task, string $de, string $para, string $mensagem)
    {
        abort_unless($task->user_id === auth()->id(), 403);
        abort_unless($task->status === $de, 422);

        $task->status = $para;
        $task->save();

        return redirect()->route('tasks.index')->with('status', $mensagem);
    }
}