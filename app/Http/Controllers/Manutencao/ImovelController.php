<?php

namespace App\Http\Controllers\Manutencao;

use App\Http\Controllers\Controller;
use App\Models\Manutencao\ImovelAssociado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImovelController extends Controller
{
    public function store(Request $request)
    {
        $dados = $request->validate([
            'associado_id' => ['required', 'integer', 'min:1'],
            'apelido' => ['nullable', 'string', 'max:100'],
            'cep' => ['required', 'string', 'max:15'],
            'logradouro' => ['required', 'string', 'max:180'],
            'numero' => ['required', 'string', 'max:30'],
            'bairro' => ['nullable', 'string', 'max:120'],
            'complemento' => ['nullable', 'string', 'max:120'],
            'cidade' => ['nullable', 'string', 'max:120'],
            'uf' => ['nullable', 'string', 'max:2'],
        ]);

        $ufLimpa = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($dados['uf'] ?? '')));

        $payload = [
            'associado_id' => (int) $dados['associado_id'],
            'apelido' => filled($dados['apelido'] ?? null) ? $dados['apelido'] : 'Imovel #' . $dados['numero'],
            'cep' => preg_replace('/\D/', '', (string) $dados['cep']),
            'logradouro' => $dados['logradouro'],
            'numero' => $dados['numero'],
            'bairro' => filled($dados['bairro'] ?? null) ? $dados['bairro'] : 'Nao informado',
            'complemento' => $dados['complemento'] ?? null,
            'cidade' => filled($dados['cidade'] ?? null) ? $dados['cidade'] : 'Nao informada',
            'uf' => strlen($ufLimpa) === 2 ? $ufLimpa : 'NI',
        ];

        try {
            $colunasDetalhadas = Schema::connection('associacao')->getColumns('imoveis_associados');
            foreach ($colunasDetalhadas as $col) {
                $nome = $col['name'] ?? null;
                if (! $nome || in_array($nome, ['id', 'created_at', 'updated_at'], true)) {
                    continue;
                }
                $nullable = (bool) ($col['nullable'] ?? true);
                $default = $col['default'] ?? null;
                $autoInc = (bool) ($col['auto_increment'] ?? false);

                if (! $nullable && $default === null && ! $autoInc && ! array_key_exists($nome, $payload)) {
                    $tipo = strtolower((string) ($col['type_name'] ?? $col['type'] ?? ''));
                    if (str_contains($tipo, 'int') || str_contains($tipo, 'dec') || str_contains($tipo, 'float') || str_contains($tipo, 'double')) {
                        $payload[$nome] = 0;
                    } elseif ($tipo === 'bool' || $tipo === 'boolean') {
                        $payload[$nome] = false;
                    } else {
                        $payload[$nome] = 'Nao informado';
                    }
                }
            }
        } catch (\Throwable $e) {
            // Mantem payload padrao caso getColumns nao seja suportado no driver
        }

        ImovelAssociado::create($payload);

        return back()->with('status', 'Imovel cadastrado com sucesso.');
    }
}