<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Services\RelatorioInadimplencia;

class InadimplenciaController extends Controller
{
    public function __invoke(RelatorioInadimplencia $relatorio)
    {
        $linhas = $relatorio->gerar();

        return view('associacao.inadimplencia', [
            'linhas' => $linhas,
            'totalGeral' => $linhas->sum('total_devido'),
            'diasTolerancia' => RelatorioInadimplencia::DIAS_TOLERANCIA,
        ]);
    }
}