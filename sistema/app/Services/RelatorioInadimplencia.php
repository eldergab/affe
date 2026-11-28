<?php

namespace App\Services;

use App\Models\Associado;
use App\Models\Cobranca;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RelatorioInadimplencia
{
    // Dias de atraso a partir dos quais o associado é considerado inadimplente.
    public const DIAS_TOLERANCIA = 30;

    /**
     * Lista os associados inadimplentes: os que têm ao menos uma cobrança em aberto
     * vencida há DIAS_TOLERANCIA dias ou mais.
     */
    public function gerar(): Collection
    {
        $hoje = now()->startOfDay();
        $limite = $hoje->copy()->subDays(self::DIAS_TOLERANCIA)->toDateString();

        // Saldo da cobrança = valor - soma dos pagamentos parciais já feitos.
        $saldo = 'valor - COALESCE((SELECT SUM(p.valor_pago) FROM pagamentos p WHERE p.cobranca_id = cobrancas.id), 0)';

        $linhas = Cobranca::query()
            ->where('status', 'aberta')
            ->where('vencimento', '<=', $limite)
            ->selectRaw("associado_id, COUNT(*) AS qtd_cobrancas, SUM($saldo) AS total_devido, MIN(vencimento) AS mais_antigo")
            ->groupBy('associado_id')
            ->orderBy('mais_antigo')
            ->get();

        // Busca todos os associados de uma vez (inclui arquivados) em vez de um por linha.
        $associados = Associado::withTrashed()
            ->whereIn('id', $linhas->pluck('associado_id'))
            ->get()
            ->keyBy('id');

        return $linhas->map(function ($linha) use ($associados, $hoje) {
            $associado = $associados[$linha->associado_id];
            $maisAntigo = Carbon::parse($linha->mais_antigo)->startOfDay();

            return [
                'associado_id' => $associado->id,
                'matricula' => $associado->matricula,
                'nome' => $associado->nome,
                'contato' => $associado->telefone ?: $associado->email,
                'qtd_cobrancas' => (int) $linha->qtd_cobrancas,
                'total_devido' => (float) $linha->total_devido,
                'mais_antigo' => $maisAntigo,
                'dias_atraso' => (int) $maisAntigo->diffInDays($hoje),
            ];
        });
    }
}