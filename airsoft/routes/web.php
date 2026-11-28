<?php
use App\Http\Controllers\AirsoftController; use Illuminate\Support\Facades\Route;
Route::view('/','welcome')->name('home');
Route::get('/inscricao',[AirsoftController::class,'form'])->name('registration.form');
Route::post('/inscricao',[AirsoftController::class,'register'])->middleware('throttle:8,1')->name('registration.store');
Route::get('/empresa/ingressar',[AirsoftController::class,'companyForm'])->name('company.form');
Route::post('/empresa/ingressar',[AirsoftController::class,'registerCompany'])->middleware('throttle:5,1')->name('company.store');
Route::get('/pagamento/{uuid}',[AirsoftController::class,'paymentStatus'])->name('payment.status');
Route::post('/webhooks/multiarena',[AirsoftController::class,'webhook'])->middleware('throttle:60,1')->name('payments.webhook');