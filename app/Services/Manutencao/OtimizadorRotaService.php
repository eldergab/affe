<?php

use App\Http\Controllers\Manutencao\AgendamentoVistoriaController;
use App\Http\Controllers\Manutencao\PainelManutencaoController;
use App\Http\Controllers\Manutencao\RelatorioVistoriaController;
use App\Http\Controllers\Manutencao\VistoriaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('manutencao')->name('manutencao.')->group(function () {
    Route::get('/painel', [PainelManutencaoController::class, 'index'])->name('painel');
    Route::post('/rota/otimizar', [PainelManutencaoController::class, 'otimizarRota'])->name('rota.otimizar');

    Route::get('/agendamentos', [AgendamentoVistoriaController::class, 'index'])->name('agendamentos.index');
    Route::post('/ag

Set-Location "I:\INVESTIR\sistema\projeto"

$svcDir = "app\Services\Manutencao"
$ctrlDir = "app\Http\Controllers\Manutencao"
$viewDir = "resources\views\manutencao"

New-Item -ItemType Directory -Force -Path $svcDir, $ctrlDir, $viewDir | Out-Null

# 1. Service: Otimizador de Rota por CEP / Proximidade Geografica
@'
<?php

namespace App\Services\Manutencao;

use App\Models\Manutencao\AgendamentoVistoria;
use Illuminate\Support\Collection;

class OtimizadorRotaService
{
    /**
     * Ordena os agendamentos ativos de um profissional na data por proximidade (Haversine quando ha coordenadas, ou CEP).
     */
    public function otimizarRotaDia(int $profissionalId, string $dataAgendada): Collection
    {
        $agendamentos = AgendamentoVistoria::with(['imovel', 'associado'])
            ->where('profissional_id', $profissionalId)
            ->whereDate('data_agendada', $dataAgendada)
            ->whereIn('status', ['agendado', 'em_andamento'])
            ->get();

        if ($agendamentos->isEmpty()) {
            return collect();
        }

        // Ordenacao inicial por CEP numerico para agrupamento regional
        $pendentes = $agendamentos->sortBy(function ($ag) {
            return preg_replace('/\D/', '', (string) ($ag->imovel->cep ?? '99999999'));
        })->values();

        $ordenados = collect();
        $atual = $pendentes->shift();
        $ordenados->push($atual);

        // Vizinho mais proximo (usa coordenadas se disponiveis, senao diferenca numerica de CEP)
        while ($pendentes->isNotEmpty()) {
            $melhorIndice = 0;
            $menorDistancia = PHP_FLOAT_MAX;

            foreach ($pendentes as $idx => $candidato) {
                $dist = $this->calcularDistancia($atual->imovel, $candidato->imovel);
                if ($dist < $menorDistancia) {
                    $menorDistancia = $dist;
                    $melhorIndice = $idx;
                }
            }

            $atual = $pendentes->pull($melhorIndice);
            $pendentes = $pendentes->values();
            $ordenados->push($atual);
        }

        foreach ($ordenados as $posicao => $agendamento) {
            $agendamento->update(['ordem_rota' => $posicao + 1]);
        }

        return $ordenados;
    }

    private function calcularDistancia($imovelA, $imovelB): float
    {
        if (
            $imovelA && $imovelB &&
            $imovelA->latitude !== null && $imovelA->longitude !== null &&
            $imovelB->latitude !== null && $imovelB->longitude !== null
        ) {
            $raioTerraKm = 6371.0;
            $dLat = deg2rad((float) $imovelB->latitude - (float) $imovelA->latitude);
            $dLon = deg2rad((float) $imovelB->longitude - (float) $imovelA->longitude);

            $a = sin($dLat / 2) * sin($dLat / 2) +
                cos(deg2rad((float) $imovelA->latitude)) * cos(deg2rad((float) $imovelB->latitude)) *
                sin($dLon / 2) * sin($dLon / 2);

            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
            return $raioTerraKm * $c;
        }

        $cepA = (int) preg_replace('/\D/', '', (string) ($imovelA->cep ?? '99999999'));
        $cepB = (int) preg_replace('/\D/', '', (string) ($imovelB->cep ?? '99999999'));

        return (float) abs($cepA - $cepB);
    }
}
