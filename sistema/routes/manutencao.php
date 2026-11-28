<?php

use App\Http\Controllers\Manutencao\AgendamentoVistoriaController;
use App\Http\Controllers\Manutencao\ImovelController;
use App\Http\Controllers\Manutencao\PainelManutencaoController;
use App\Http\Controllers\Manutencao\RelatorioVistoriaController;
use App\Http\Controllers\Manutencao\VistoriaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('manutencao')->name('manutencao.')->group(function () {
    Route::get('/painel', [PainelManutencaoController::class, 'index'])->name('painel');
    Route::post('/rota/otimizar', [PainelManutencaoController::class, 'otimizarRota'])->name('rota.otimizar');
    Route::post('/imoveis', [ImovelController::class, 'store'])->name('imoveis.store');
    Route::get('/agendamentos', [AgendamentoVistoriaController::class, 'index'])->name('agendamentos.index');
    Route::post('/agendamentos', [AgendamentoVistoriaController::class, 'store'])->name('agendamentos.store');
    Route::get('/vistoria/{agendamento}', [VistoriaController::class, 'formulario'])->name('vistoria.formulario');
    Route::post('/vistoria/{agendamento}', [VistoriaController::class, 'salvar'])->name('vistoria.salvar');
    Route::get('/relatorio/{vistoria}', [RelatorioVistoriaController::class, 'show'])->name('relatorio.show');
});