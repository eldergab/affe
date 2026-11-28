<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Models\Associado;
use App\Models\Cobranca;
use App\Services\RelatorioInadimplencia;

class PainelController extends Controller
{
    // Painel inicial da associação: números-resumo.
    public function __invoke(RelatorioInadimplencia $relatorio)
    {
        $inadimplentes = $relatorio->gerar();

        return view('associacao.painel', [
            'associadosAtivos' => Associado::ativos()->count(),
            'cobrancasAbertas' => Cobranca::where('status', 'aberta')->count(),
            'inadimplentes' => $inadimplentes->count(),
            'totalEmAtraso' => $inadimplentes->sum('total_devido'),
        ]);
    }
}