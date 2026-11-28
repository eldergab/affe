<?php

namespace App\Http\Controllers\Manutencao;

use App\Http\Controllers\Controller;
use App\Models\Manutencao\AgendamentoVistoria;
use App\Models\Manutencao\ImovelAssociado;
use App\Models\Manutencao\ProfissionalVistoria;
use App\Models\Manutencao\VistoriaItem;
use App\Services\Manutencao\OtimizadorRotaService;
use App\Services\Manutencao\VerificadorElegibilidadeVistoria;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PainelManutencaoController extends Controller
{
    public function index(Request $request, VerificadorElegibilidadeVistoria $verificador)
    {
        $dataFiltro = $request->input('data', Carbon::today()->toDateString());
        $profissionais = ProfissionalVistoria::where('ativo', true)->get();
        $imoveis = ImovelAssociado::orderBy('id', 'desc')->get();
        $associados = $this->listarAssociados();
        $alertasCapacidade = [];

        foreach ($profissionais as $prof) {
            $alertasCapacidade[] = array_merge(['nome' => $prof->nome], $verificador->verificarCapacidadeDia($prof->id, $dataFiltro));
        }

        $agendamentosDia = AgendamentoVistoria::with(['associado', 'imovel', 'profissional', 'vistoria'])
            ->whereDate('data_agendada', $dataFiltro)
            ->orderBy('ordem_rota')
            ->orderBy('id')
            ->get();

        $bloqueadosInadimplencia = AgendamentoVistoria::with(['associado', 'imovel'])
            ->where('status', 'bloqueado_inadimplencia')
            ->latest()
            ->limit(15)
            ->get();

        $saudePatrimonio = [
            'risco_seguranca' => VistoriaItem::where('severidade_aplicada', 1)->whereIn('situacao', ['critico', 'atencao'])->count(),
            'risco_estrutura' => VistoriaItem::where('severidade_aplicada', 2)->whereIn('situacao', ['critico', 'atencao'])->count(),
            'manutencao_leve' => VistoriaItem::where('severidade_aplicada', 3)->whereIn('situacao', ['critico', 'atencao'])->count(),
        ];

        return view('manutencao.painel', compact(
            'dataFiltro',
            'profissionais',
            'imoveis',
            'associados',
            'alertasCapacidade',
            'agendamentosDia',
            'bloqueadosInadimplencia',
            'saudePatrimonio'
        ));
    }

    public function otimizarRota(Request $request, OtimizadorRotaService $otimizador)
    {
        $dados = $request->validate([
            'profissional_id' => ['required', 'integer'],
            'data_agendada' => ['required', 'date'],
        ]);

        $otimizador->otimizarRotaDia((int) $dados['profissional_id'], (string) $dados['data_agendada']);

        return back()->with('status', 'Rota do dia otimizada por CEP/proximidade com sucesso.');
    }

    private function listarAssociados()
    {
        try {
            $conexao = DB::connection('associacao');
            $schema = Schema::connection('associacao');

            foreach (['associados', 'membros', 'clientes', 'users'] as $tabela) {
                if ($schema->hasTable($tabela)) {
                    $colunas = $schema->getColumnListing($tabela);
                    $colunaRotulo = collect(['nome', 'razao_social', 'nome_completo', 'name', 'email'])
                        ->first(fn ($col) => in_array($col, $colunas, true));

                    $registros = $conexao->table($tabela)->orderBy('id', 'desc')->limit(200)->get();

                    return $registros->map(function ($item) use ($colunaRotulo) {
                        $rotulo = $colunaRotulo ? ($item->{$colunaRotulo} ?? null) : null;
                        return (object) [
                            'id' => $item->id,
                            'rotulo' => $rotulo ? "#{$item->id} — {$rotulo}" : "Associado #{$item->id}",
                        ];
                    });
                }
            }
        } catch (\Throwable $e) {
            // Mantem fallback seguro caso a conexao ou tabela ainda nao esteja disponivel
        }

        return collect();
    }
}