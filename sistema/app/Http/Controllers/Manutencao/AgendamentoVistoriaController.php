<?php

namespace App\Http\Controllers\Manutencao;

use App\Http\Controllers\Controller;
use App\Models\Manutencao\AgendamentoVistoria;
use App\Services\Manutencao\VerificadorElegibilidadeVistoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgendamentoVistoriaController extends Controller
{
    public function __construct(
        private readonly VerificadorElegibilidadeVistoria $verificador
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = AgendamentoVistoria::with(['associado', 'imovel', 'profissional'])
            ->orderBy('data_agendada')
            ->orderBy('ordem_rota');

        if ($request->filled('data')) {
            $query->whereDate('data_agendada', $request->string('data'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('associado_id')) {
            $query->where('associado_id', (int) $request->input('associado_id'));
        }

        return response()->json($query->get());
    }

        public function store(\Illuminate\Http\Request $request, \App\Services\Manutencao\VerificadorElegibilidadeVistoria $verificador)
    {
        $dados = $request->validate([
            'associado_id' => ['required', 'integer', 'min:1'],
            'imovel_id' => ['required', 'integer', 'min:1'],
            'profissional_id' => ['nullable', 'integer', 'min:1'],
            'data_agendada' => ['required', 'date'],
            'janela_horario' => ['nullable', 'string', 'max:30'],
        ]);

        $elegibilidade = $verificador->verificarAdimplencia((int) $dados['associado_id']);

        if (! $elegibilidade['elegivel']) {
            $agendamentoBloqueado = \App\Models\Manutencao\AgendamentoVistoria::create([
                'associado_id' => (int) $dados['associado_id'],
                'imovel_id' => (int) $dados['imovel_id'],
                'profissional_id' => $dados['profissional_id'] ?? null,
                'data_agendada' => $dados['data_agendada'],
                'janela_horario' => $dados['janela_horario'] ?? null,
                'status' => 'bloqueado_inadimplencia',
                'motivo_bloqueio' => $elegibilidade['motivo_bloqueio'],
            ]);

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'agendado' => false,
                    'mensagem' => $elegibilidade['motivo_bloqueio'],
                    'agendamento' => $agendamentoBloqueado,
                ], 422, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }

            return back()->withErrors([
                'agendamento' => $elegibilidade['motivo_bloqueio'] ?? 'Agendamento bloqueado por inadimplencia.',
            ]);
        }

        $agendamento = \App\Models\Manutencao\AgendamentoVistoria::create([
            'associado_id' => (int) $dados['associado_id'],
            'imovel_id' => (int) $dados['imovel_id'],
            'profissional_id' => $dados['profissional_id'] ?? null,
            'data_agendada' => $dados['data_agendada'],
            'janela_horario' => $dados['janela_horario'] ?? null,
            'status' => 'agendado',
            'motivo_bloqueio' => null,
        ]);

        $capacidade = isset($dados['profissional_id']) && $dados['profissional_id']
            ? $verificador->verificarCapacidadeDia((int) $dados['profissional_id'], (string) $dados['data_agendada'])
            : null;

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'agendado' => true,
                'mensagem' => 'Agendamento realizado com sucesso.',
                'agendamento' => $agendamento,
                'capacidade_profissional' => $capacidade,
            ], 201, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        return redirect()
            ->route('manutencao.painel', ['data' => $dados['data_agendada']])
            ->with('status', 'Agendamento realizado com sucesso.');
    }
}