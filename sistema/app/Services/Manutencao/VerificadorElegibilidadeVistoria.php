<?php

namespace App\Services\Manutencao;

use App\Models\Manutencao\AgendamentoVistoria;
use App\Models\Manutencao\ProfissionalVistoria;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VerificadorElegibilidadeVistoria
{
    private function resultado(bool $elegivel, int $diasAtraso, string $motivo): array
    {
        return [
            'elegivel' => $elegivel,
            'adimplente' => $elegivel,
            'dias_atraso' => $diasAtraso,
            'motivo_bloqueio' => $elegivel ? null : $motivo,
            'motivo' => $motivo,
        ];
    }

    public function verificarAdimplencia(int $associadoId): array
    {
        $hoje = Carbon::today();

        try {
            $conexao = DB::connection('associacao');
            $schema = Schema::connection('associacao');

            if (! $schema->hasTable('cobrancas')) {
                return $this->resultado(true, 0, 'Tabela cobrancas nao encontrada na base associacao.');
            }

            $colunas = $schema->getColumnListing('cobrancas');
            $colunaAssociado = collect(['associado_id', 'membro_id', 'cliente_id', 'user_id'])
                ->first(fn ($col) => in_array($col, $colunas, true));

            if (! $colunaAssociado) {
                return $this->resultado(true, 0, 'Coluna de vinculo do associado nao encontrada em cobrancas.');
            }

            $colunaVencimento = collect(['data_vencimento', 'vencimento', 'dt_vencimento', 'data_limite', 'due_date'])
                ->first(fn ($col) => in_array($col, $colunas, true));

            $colunaStatus = collect(['status', 'situacao', 'estado'])
                ->first(fn ($col) => in_array($col, $colunas, true));

            if (! $colunaVencimento) {
                return $this->resultado(true, 0, 'Coluna de vencimento nao encontrada em cobrancas; verificacao ignorada.');
            }

            $query = $conexao->table('cobrancas')
                ->where($colunaAssociado, $associadoId)
                ->whereDate($colunaVencimento, '<', $hoje->toDateString());

            if ($colunaStatus) {
                $query->where(function ($q) use ($colunaStatus) {
                    $q->whereNull($colunaStatus)
                        ->orWhereNotIn($colunaStatus, ['pago', 'quitado', 'cancelado', 'isento', 'paid']);
                });
            }

            $cobrancasVencidas = $query->get();
            $maiorAtraso = 0;

            foreach ($cobrancasVencidas as $cobranca) {
                $valorVencimento = $cobranca->{$colunaVencimento} ?? null;
                if (! empty($valorVencimento)) {
                    $dias = Carbon::parse($valorVencimento)->startOfDay()->diffInDays($hoje);
                    if ($dias > $maiorAtraso) {
                        $maiorAtraso = (int) $dias;
                    }
                }
            }

            if ($maiorAtraso >= 1) {
                return $this->resultado(false, $maiorAtraso, "Associado possui cobranca vencida ha {$maiorAtraso} dia(s).");
            }

            return $this->resultado(true, 0, 'Associado adimplente.');
        } catch (\Throwable $e) {
            return $this->resultado(true, 0, 'Falha ao consultar cobrancas: ' . $e->getMessage());
        }
    }

    public function verificarCapacidadeDia(int $profissionalId, string $dataAgendada): array
    {
        $profissional = ProfissionalVistoria::find($profissionalId);
        $capacidadeDiaria = max(1, (int) ($profissional->capacidade_diaria ?? 6));

        $agendamentosAtivos = AgendamentoVistoria::where('profissional_id', $profissionalId)
            ->whereDate('data_agendada', $dataAgendada)
            ->whereNotIn('status', ['cancelado', 'bloqueado_inadimplencia'])
            ->count();

        $percentual = round(($agendamentosAtivos / $capacidadeDiaria) * 100, 1);

        return [
            'profissional_id' => $profissionalId,
            'agendamentos_ativos' => $agendamentosAtivos,
            'capacidade_diaria' => $capacidadeDiaria,
            'percentual_ocupacao' => $percentual,
            'gatilho_80_atingido' => $percentual >= 80,
        ];
    }
}