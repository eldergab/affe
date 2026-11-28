<?php

namespace App\Console\Commands;

use App\Models\Associado;
use App\Models\Cobranca;
use App\Models\TipoCobranca;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GerarMensalidades extends Command
{
    protected $signature = 'mensalidades:gerar {competencia? : Mês no formato AAAA-MM (padrão: mês atual)}';

    protected $description = 'Gera as mensalidades do mês para os associados ativos não isentos';

    // Dia do mês em que a mensalidade vence.
    private const DIA_VENCIMENTO = 10;

    public function handle(): int
    {
        // 1) Valida o mês informado (ou usa o mês atual).
        $texto = $this->argument('competencia') ?? now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $texto)) {
            $this->error('Competência inválida. Use o formato AAAA-MM, por exemplo: 2026-12');
            return self::FAILURE;
        }

        $competencia = Carbon::createFromFormat('!Y-m', $texto);      // dia 1 do mês
        $vencimento = $competencia->copy()->day(self::DIA_VENCIMENTO);
        $fimDoMes = $competencia->copy()->endOfMonth();

        // 2) Localiza o tipo "Mensalidade".
        $tipo = TipoCobranca::where('nome', 'Mensalidade')->first();

        if (! $tipo) {
            $this->error('Tipo "Mensalidade" não encontrado. Rode: php artisan db:seed --class=TipoCobrancaSeeder');
            return self::FAILURE;
        }

        $criadas = 0;
        $jaExistiam = 0;
        $ignorados = 0;

        // 3) Percorre os associados ativos.
        foreach (Associado::ativos()->with('categoria')->get() as $associado) {
            $categoria = $associado->categoria;

            // Pula: categoria isenta, sem valor definido ou ingresso depois do mês.
            if ($categoria->isenta
                || (float) $categoria->valor_mensalidade <= 0
                || $associado->data_ingresso->gt($fimDoMes)) {
                $ignorados++;
                continue;
            }

            // firstOrCreate: se já existe a cobrança do mês, não duplica.
            $cobranca = Cobranca::firstOrCreate(
                [
                    'associado_id' => $associado->id,
                    'tipo_cobranca_id' => $tipo->id,
                    'competencia' => $competencia->toDateString(),
                ],
                [
                    'valor' => $categoria->valor_mensalidade,
                    'vencimento' => $vencimento->toDateString(),
                    'status' => 'aberta',
                ]
            );

            $cobranca->wasRecentlyCreated ? $criadas++ : $jaExistiam++;
        }

        $this->info("Competência {$texto}: {$criadas} criada(s), {$jaExistiam} já existia(m), {$ignorados} ignorado(s).");

        return self::SUCCESS;
    }
}