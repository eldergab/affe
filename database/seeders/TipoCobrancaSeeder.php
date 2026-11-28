<?php

namespace Database\Seeders;

use App\Models\TipoCobranca;
use Illuminate\Database\Seeder;

class TipoCobrancaSeeder extends Seeder
{
    /**
     * Cria os tipos básicos de cobrança.
     * Mensalidade é recorrente (gerada todo mês); contribuição extra é avulsa.
     */
    public function run(): void
    {
        $tipos = [
            ['nome' => 'Mensalidade',        'recorrente' => true],
            ['nome' => 'Contribuição extra', 'recorrente' => false],
        ];

        foreach ($tipos as $dados) {
            // Procura pelo nome; se existir atualiza, senão cria (não duplica).
            TipoCobranca::updateOrCreate(
                ['nome' => $dados['nome']],
                $dados + ['ativo' => true]
            );
        }
    }
}