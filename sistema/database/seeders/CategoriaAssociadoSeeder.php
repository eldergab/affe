<?php

namespace Database\Seeders;

use App\Models\CategoriaAssociado;
use Illuminate\Database\Seeder;

class CategoriaAssociadoSeeder extends Seeder
{
    /**
     * Cria/atualiza as três categorias de associado.
     */
    public function run(): void
    {
        $categorias = [
            ['nome' => 'Efetivo',      'valor_mensalidade' => 50, 'isenta' => false],
            ['nome' => 'Contribuinte', 'valor_mensalidade' => 50, 'isenta' => false],
            ['nome' => 'Honorário',    'valor_mensalidade' => 0,  'isenta' => true],  // suposição: isento
        ];

        foreach ($categorias as $dados) {
            CategoriaAssociado::updateOrCreate(
                ['nome' => $dados['nome']],
                $dados + ['ativo' => true]
            );
        }
    }
}