<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = auth()->user()->agents()->latest()->get();
        return view('agents.index', compact('agents'));
    }

    public function create()
    {
        return view('agents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['required', 'in:openai,anthropic,google,outro'],
            'model' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $request->user()->agents()->create($data);

        return redirect()->route('agents.index')->with('status', 'Agente criado.');
    }

    public function seedTeam(Request $request)
    {
        $user = $request->user();

        $equipe = [
            ['Arquiteto de sistemas', "Define a arquitetura do sistema: m\u{00F3}dulos, banco de dados, tecnologias e como as partes se comunicam. Prop\u{00F5}e a estrutura antes de qualquer c\u{00F3}digo."],
            ['Programador', "Escreve c\u{00F3}digo limpo e comentado em Laravel e PHP conforme a arquitetura aprovada, em passos pequenos e test\u{00E1}veis."],
            ['Analista de requisitos', "Levanta e organiza os requisitos: o que o sistema deve fazer, para quem, regras de neg\u{00F3}cio e prioridades."],
            ['Pesquisador', "Pesquisa alternativas, ferramentas e boas pr\u{00E1}ticas, comparando custos, limites e riscos, e resume com clareza."],
            ['Gerente de projetos', "Divide o objetivo em tarefas ordenadas, define prioridades e prazos e acompanha o andamento."],
            ['Testador', "Revisa o resultado, procura erros e falhas de seguran\u{00E7}a e prop\u{00F5}e casos de teste e corre\u{00E7}\u{00F5}es."],
        ];

        $criados = 0;

        foreach ($equipe as [$nome, $funcao]) {
            if (! $user->agents()->where('name', $nome)->exists()) {
                $user->agents()->create([
                    'name' => $nome,
                    'provider' => 'google',
                    'model' => null,
                    'role' => $funcao,
                    'is_active' => true,
                ]);
                $criados++;
            }
        }

        $mensagem = $criados > 0
            ? $criados . ' agente(s) criado(s).'
            : "A equipe padr\u{00E3}o j\u{00E1} existe.";

        return redirect()->route('agents.index')->with('status', $mensagem);
    }

    public function destroy(Agent $agent)
    {
        abort_unless($agent->user_id === auth()->id(), 403);
        $agent->delete();

        return redirect()->route('agents.index')->with('status', 'Agente removido.');
    }
}