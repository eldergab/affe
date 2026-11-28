<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Models\Associado;
use App\Models\Cobranca;
use App\Models\Pagamento;
use App\Models\TipoCobranca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CobrancaController extends Controller
{
    // Lista de cobranças, com busca por associado e filtro por situação.
    public function index(Request $request)
    {
        $busca = trim((string) $request->query('busca', ''));
        $status = $request->query('status');

        $cobrancas = Cobranca::with(['associado', 'tipo'])
            ->withSum('pagamentos as total_pago', 'valor_pago')
            ->when($busca !== '', function ($consulta) use ($busca) {
                $consulta->whereHas('associado', function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                      ->orWhere('matricula', 'like', "%{$busca}%");
                });
            })
            ->when($status === 'vencida', fn ($c) => $c->vencidas())
            ->when(
                in_array($status, ['aberta', 'paga', 'cancelada'], true),
                fn ($c) => $c->where('status', $status)
            )
            ->orderByDesc('vencimento')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('associacao.cobrancas.index', [
            'cobrancas' => $cobrancas,
            'busca' => $busca,
            'status' => $status,
        ]);
    }

    // Formulário de nova cobrança (contribuição extra ou outro valor avulso).
    public function create()
    {
        return view('associacao.cobrancas.create', [
            'associados' => Associado::orderBy('nome')->get(['id', 'matricula', 'nome', 'situacao']),
            'tipos' => TipoCobranca::where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate(
            [
                'associado_id' => ['required', Rule::exists(Associado::class, 'id')->whereNull('deleted_at')],
                'tipo_cobranca_id' => ['required', Rule::exists(TipoCobranca::class, 'id')],
                'valor' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
                'vencimento' => ['required', 'date'],
                'competencia' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
                'descricao' => ['nullable', 'string', 'max:150'],
                'ja_paga' => ['nullable', 'boolean'],
                'data_pagamento' => ['required_if:ja_paga,1', 'nullable', 'date', 'before_or_equal:today'],
                'forma_pagamento' => ['required_if:ja_paga,1', 'nullable', Rule::in(['dinheiro', 'pix', 'transferencia', 'outro'])],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'required_if' => 'O campo :attribute é obrigatório quando a cobrança já está paga.',
                'numeric' => 'Informe um valor numérico.',
                'min.numeric' => 'O valor deve ser maior que zero.',
                'max.numeric' => 'O valor informado é grande demais.',
                'date' => 'Informe uma data válida em :attribute.',
                'before_or_equal' => 'A data do pagamento não pode ser futura.',
                'regex' => 'Informe a competência como mês/ano.',
                'exists' => 'Seleção inválida em :attribute.',
                'in' => 'Forma de pagamento inválida.',
                'max.string' => 'O campo :attribute deve ter no máximo :max caracteres.',
            ],
            [
                'associado_id' => 'associado',
                'tipo_cobranca_id' => 'tipo de cobrança',
                'valor' => 'valor',
                'vencimento' => 'vencimento',
                'competencia' => 'competência',
                'descricao' => 'descrição',
                'data_pagamento' => 'data do pagamento',
                'forma_pagamento' => 'forma de pagamento',
            ]
        );

        // A competência vem como "AAAA-MM"; no banco fica o 1º dia do mês.
        $competencia = ! empty($dados['competencia']) ? $dados['competencia'] . '-01' : null;

        // Mesma regra do banco: um tipo de cobrança por associado e competência.
        if ($competencia && Cobranca::where('associado_id', $dados['associado_id'])
                ->where('tipo_cobranca_id', $dados['tipo_cobranca_id'])
                ->where('competencia', $competencia)
                ->exists()) {
            return back()->withInput()->withErrors([
                'competencia' => 'Já existe uma cobrança deste tipo para este associado nesta competência.',
            ]);
        }

        $jaPaga = $request->boolean('ja_paga');

        // Cria a cobrança e, se for o caso, o pagamento juntos (tudo ou nada).
        DB::connection('associacao')->transaction(function () use ($dados, $competencia, $jaPaga, $request) {
            $cobranca = Cobranca::create([
                'associado_id' => $dados['associado_id'],
                'tipo_cobranca_id' => $dados['tipo_cobranca_id'],
                'competencia' => $competencia,
                'descricao' => $dados['descricao'] ?? null,
                'valor' => $dados['valor'],
                'vencimento' => $dados['vencimento'],
                'status' => 'aberta',
            ]);

            if ($jaPaga) {
                // A quitação automática (status "paga") é feita pelo model Pagamento.
                Pagamento::create([
                    'cobranca_id' => $cobranca->id,
                    'valor_pago' => $dados['valor'],
                    'data_pagamento' => $dados['data_pagamento'],
                    'forma_pagamento' => $dados['forma_pagamento'],
                    'observacao' => 'Registrado junto com a cobrança',
                    'registrado_por' => $request->user()->id,
                ]);
            }
        });

        return redirect()->route('associacao.cobrancas.index')
            ->with('status', $jaPaga ? 'Cobrança criada e já registrada como paga.' : 'Cobrança criada com sucesso.');
    }

    // Gera as mensalidades do mês escolhido (mesmo comando usado no PowerShell).
    public function gerar(Request $request)
    {
        $request->validate(
            ['competencia' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']],
            ['regex' => 'Competência inválida.', 'required' => 'Informe o mês.']
        );

        $codigo = Artisan::call('mensalidades:gerar', ['competencia' => $request->input('competencia')]);
        $saida = trim(Artisan::output());

        return redirect()->route('associacao.cobrancas.index')
            ->with($codigo === 0 ? 'status' : 'erro', $saida);
    }
}