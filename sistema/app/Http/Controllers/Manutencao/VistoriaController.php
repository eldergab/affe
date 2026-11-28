<?php

namespace App\Http\Controllers\Manutencao;

use App\Http\Controllers\Controller;
use App\Models\Manutencao\AgendamentoVistoria;
use App\Models\Manutencao\CategoriaChecklist;
use App\Models\Manutencao\Vistoria;
use App\Models\Manutencao\VistoriaFoto;
use App\Models\Manutencao\VistoriaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VistoriaController extends Controller
{
    public function formulario(AgendamentoVistoria $agendamento)
    {
        abort_if($agendamento->status === 'bloqueado_inadimplencia', 403, 'Agendamento bloqueado por inadimplencia.');
        $agendamento->load(['associado', 'imovel', 'profissional', 'vistoria.itens', 'vistoria.fotos']);

        $categorias = CategoriaChecklist::with(['itens' => function ($q) {
            $q->where('ativo', true)->orderBy('severidade_padrao');
        }])->where('ativo', true)->orderBy('ordem')->get();

        return view('manutencao.checklist', compact('agendamento', 'categorias'));
    }

    public function salvar(Request $request, AgendamentoVistoria $agendamento)
    {
        abort_if($agendamento->status === 'bloqueado_inadimplencia', 403, 'Agendamento bloqueado por inadimplencia.');

        $dados = $request->validate([
            'profissional_id' => ['required', 'integer'],
            'observacoes_gerais' => ['nullable', 'string'],
            'finalizar' => ['nullable', 'boolean'],
            'itens' => ['required', 'array'],
            'itens.*.item_checklist_id' => ['required', 'integer'],
            'itens.*.situacao' => ['required', 'in:conforme,atencao,critico,nao_aplica'],
            'itens.*.severidade_aplicada' => ['required', 'integer', 'in:1,2,3'],
            'itens.*.observacao_item' => ['nullable', 'string'],
            'fotos.*' => ['nullable', 'image', 'max:5120'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $finalizar = (bool) ($dados['finalizar'] ?? false);

        $vistoria = DB::connection('associacao')->transaction(function () use ($request, $agendamento, $dados, $finalizar) {
            $vistoria = Vistoria::updateOrCreate(
                ['agendamento_id' => $agendamento->id],
                [
                    'profissional_id' => (int) $dados['profissional_id'],
                    'iniciado_em' => $agendamento->vistoria?->iniciado_em ?? now(),
                    'finalizado_em' => $finalizar ? now() : null,
                    'observacoes_gerais' => $dados['observacoes_gerais'] ?? null,
                    'status_relatorio' => $finalizar ? 'finalizado' : 'rascunho',
                ]
            );

            foreach ($dados['itens'] as $itemData) {
                VistoriaItem::updateOrCreate(
                    ['vistoria_id' => $vistoria->id, 'item_checklist_id' => (int) $itemData['item_checklist_id']],
                    [
                        'situacao' => $itemData['situacao'],
                        'severidade_aplicada' => (int) $itemData['severidade_aplicada'],
                        'observacao_item' => $itemData['observacao_item'] ?? null,
                    ]
                );
            }

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $arquivo) {
                    $caminho = $arquivo->store('vistorias/' . $vistoria->id, 'public');
                    VistoriaFoto::create([
                        'vistoria_id' => $vistoria->id,
                        'caminho_arquivo' => $caminho,
                        'latitude' => $dados['latitude'] ?? null,
                        'longitude' => $dados['longitude'] ?? null,
                        'capturado_em' => now(),
                    ]);
                }
            }

            $agendamento->update(['status' => $finalizar ? 'concluido' : 'em_andamento']);

            return $vistoria;
        });

        if ($finalizar) {
            return redirect()->route('manutencao.relatorio.show', $vistoria)->with('status', 'Vistoria finalizada e relatorio gerado.');
        }

        return back()->with('status', 'Rascunho da vistoria salvo.');
    }
}