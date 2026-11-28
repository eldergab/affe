<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChecklistInicialSeeder extends Seeder
{
    public function run(): void
    {
        $db = DB::connection('associacao');
        $agora = now();

        $categorias = [
            [
                'nome' => 'Elétrica',
                'ordem' => 1,
                'itens' => [
                    ['descricao' => 'Quadro de disjuntores (aquecimento, disjuntor desarmando ou identificação)', 'severidade_padrao' => 1],
                    ['descricao' => 'Tomadas e interruptores (mau contato, folga ou fiação exposta)', 'severidade_padrao' => 1],
                    ['descricao' => 'Chuveiro elétrico (conexões, aterramento e funcionamento)', 'severidade_padrao' => 1],
                ],
            ],
            [
                'nome' => 'Hidráulica',
                'ordem' => 2,
                'itens' => [
                    ['descricao' => 'Vazamentos visíveis em sifões, torneiras e registros', 'severidade_padrao' => 2],
                    ['descricao' => 'Caixa acoplada ou válvula de descarga (vazamento contínuo / acionamento)', 'severidade_padrao' => 3],
                    ['descricao' => 'Pressão da água e escoamento de ralos/pias', 'severidade_padrao' => 3],
                ],
            ],
            [
                'nome' => 'Alvenaria e Cobertura',
                'ordem' => 3,
                'itens' => [
                    ['descricao' => 'Trincas ou rachaduras em paredes, vigas e lajes', 'severidade_padrao' => 1],
                    ['descricao' => 'Manchas de umidade, infiltração ou mofo em paredes e tetos', 'severidade_padrao' => 2],
                    ['descricao' => 'Telhas deslocadas/trincadas e calhas obstruídas', 'severidade_padrao' => 2],
                ],
            ],
            [
                'nome' => 'Esquadrias e Pintura',
                'ordem' => 4,
                'itens' => [
                    ['descricao' => 'Fechaduras, trancas e dobradiças de portas/janelas externas', 'severidade_padrao' => 1],
                    ['descricao' => 'Vedação de janelas contra entrada de água da chuva', 'severidade_padrao' => 2],
                    ['descricao' => 'Descascamento ou desgaste de pintura interna/externa', 'severidade_padrao' => 3],
                ],
            ],
        ];

        foreach ($categorias as $catData) {
            $categoriaId = $db->table('categorias_checklist')->insertGetId([
                'nome' => $catData['nome'],
                'ordem' => $catData['ordem'],
                'ativo' => true,
                'created_at' => $agora,
                'updated_at' => $agora,
            ]);

            foreach ($catData['itens'] as $item) {
                $db->table('itens_checklist')->insert([
                    'categoria_id' => $categoriaId,
                    'descricao' => $item['descricao'],
                    'severidade_padrao' => $item['severidade_padrao'],
                    'ativo' => true,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ]);
            }
        }
    }
}