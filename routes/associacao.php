<?php

use App\Http\Controllers\Associacao\AssociadoController;
use App\Http\Controllers\Associacao\CategoriaAssociadoController;
use App\Http\Controllers\Associacao\CobrancaController;
use App\Http\Controllers\Associacao\InadimplenciaController;
use App\Http\Controllers\Associacao\PagamentoController;
use App\Http\Controllers\Associacao\PainelController;
use Illuminate\Support\Facades\Route;

// Área da associação: exige login e perfil.
// 'perfil:financeiro' libera financeiro e administrador (o administrador sempre passa).
Route::middleware(['auth', 'perfil:financeiro'])
    ->prefix('associacao')
    ->name('associacao.')
    ->group(function () {
        Route::get('/', PainelController::class)->name('painel');
        // Categorias de associados.
        Route::resource('categorias', CategoriaAssociadoController::class)
            ->parameters(['categorias' => 'categoria'])
            ->except(['show', 'destroy']);

        Route::post('categorias/{categoria}/alternar-status', [CategoriaAssociadoController::class, 'alternarStatus'])
            ->name('categorias.alternar-status');

        // Lista, cadastro e edição (sem exclusão: o associado é "desligado").
        Route::resource('associados', AssociadoController::class)
            ->except(['show', 'destroy']);
        Route::get('associados/{associado}', [AssociadoController::class, 'show'])->name('associados.show');
        Route::post('associados/{associado}/desligar', [AssociadoController::class, 'desligar'])
            ->name('associados.desligar');

        Route::post('associados/{associado}/reativar', [AssociadoController::class, 'reativar'])
            ->name('associados.reativar');

        // Cobranças: lista, nova cobrança avulsa e geração de mensalidades.
        Route::get('cobrancas', [CobrancaController::class, 'index'])->name('cobrancas.index');
        Route::get('cobrancas/create', [CobrancaController::class, 'create'])->name('cobrancas.create');
        Route::post('cobrancas', [CobrancaController::class, 'store'])->name('cobrancas.store');
        Route::post('cobrancas/gerar', [CobrancaController::class, 'gerar'])->name('cobrancas.gerar');

        // Registro de pagamento de uma cobrança.
        Route::get('cobrancas/{cobranca}/pagamento', [PagamentoController::class, 'create'])->name('cobrancas.pagamento.create');
        Route::post('cobrancas/{cobranca}/pagamento', [PagamentoController::class, 'store'])->name('cobrancas.pagamento.store');

        // Relatório de inadimplência.
        Route::get('inadimplencia', InadimplenciaController::class)->name('inadimplencia');
    });