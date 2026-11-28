<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\AirsoftController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/inscricao', [AirsoftController::class, 'form'])->name('registration.form');
Route::post('/inscricao', [AirsoftController::class, 'register'])->middleware('throttle:8,1')->name('registration.store');
Route::get('/empresa/ingressar', [AirsoftController::class, 'companyForm'])->name('company.form');
Route::post('/empresa/ingressar', [AirsoftController::class, 'registerCompany'])->middleware('throttle:5,1')->name('company.store');
Route::get('/pagamento/{uuid}', [AirsoftController::class, 'paymentStatus'])->name('payment.status');
Route::post('/webhooks/multiarena', [AirsoftController::class, 'webhook'])->middleware('throttle:60,1')->name('payments.webhook');

Route::middleware('guest')->group(function () {
    Route::get('/admin/entrar', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/entrar', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.store');
});

Route::middleware(['auth', 'airsoft.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/participantes', [AdminManagementController::class, 'players'])->name('players');
    Route::get('/empresas', [AdminManagementController::class, 'companies'])->name('companies');
    Route::get('/pagamentos', [AdminManagementController::class, 'payments'])->name('payments');
    Route::post('/sair', [AdminAuthController::class, 'logout'])->name('logout');
});
