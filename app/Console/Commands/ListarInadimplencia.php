<?php

namespace App\Console\Commands;

use App\Services\RelatorioInadimplencia;
use Illuminate\Console\Command;

class ListarInadimplencia extends Command
{
    protected $signature = 'inadimplencia:listar';

    protected $description = 'Lista os associados inadimplentes';

    public function handle(RelatorioInadimplencia $relatorio): int
    {
        $linhas = $relatorio->gerar();

        if ($linhas->isEmpty()) {
            $this->info('Nenhum associado inadimplente.');
            return self::SUCCESS;
        }

        $this->table(
            ['Matrícula', 'Nome', 'Cobranças', 'Total devido (R$)', 'Mais antiga', 'Dias de atraso'],
            $linhas->map(fn ($l) => [
                $l['matricula'],
                $l['nome'],
                $l['qtd_cobrancas'],
                number_format($l['total_devido'], 2, ',', '.'),
                $l['mais_antigo']->format('d/m/Y'),
                $l['dias_atraso'],
            ])->all()
        );

        $total = number_format($linhas->sum('total_devido'), 2, ',', '.');
        $this->info("{$linhas->count()} associado(s) inadimplente(s). Total em atraso: R$ {$total}");

        return self::SUCCESS;
    }
}