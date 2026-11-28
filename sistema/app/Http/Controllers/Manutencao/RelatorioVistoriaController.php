<?php

namespace App\Http\Controllers\Manutencao;

use App\Http\Controllers\Controller;
use App\Models\Manutencao\Vistoria;

class RelatorioVistoriaController extends Controller
{
    public function show(Vistoria $vistoria)
    {
        $vistoria->load(['agendamento.associado', 'agendamento.imovel', 'profissional', 'fotos', 'itens.itemChecklist.categoria']);

        $itensOrdenados = $vistoria->itens->sortBy(function ($item) {
            $pesoSituacao = match ($item->situacao) {
                'critico' => 1,
                'atencao' => 2,
                'conforme' => 3,
                default => 4,
            };
            return sprintf('%d-%d-%06d', $item->severidade_aplicada, $pesoSituacao, $item->id);
        })->values();

        $resumoSeveridade = [
            1 => $itensOrdenados->where('severidade_aplicada', 1)->whereIn('situacao', ['critico', 'atencao'])->count(),
            2 => $itensOrdenados->where('severidade_aplicada', 2)->whereIn('situacao', ['critico', 'atencao'])->count(),
            3 => $itensOrdenados->where('severidade_aplicada', 3)->whereIn('situacao', ['critico', 'atencao'])->count(),
        ];

        return view('manutencao.relatorio', compact('vistoria', 'itensOrdenados', 'resumoSeveridade'));
    }
}