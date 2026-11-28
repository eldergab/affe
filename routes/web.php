<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return view('dashboard', [
        'aguardando' => $user->tasks()->where('status', 'aguardando_aprovacao')->count(),
        'aprovadas' => $user->tasks()->where('status', 'aprovada')->count(),
        'concluidas' => $user->tasks()->where('status', 'concluida')->count(),
        'totalProjetos' => $user->projects()->count(),
        'agentesAtivos' => $user->agents()->where('is_active', true)->count(),
    ]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::post('agents/seed-team', [AgentController::class, 'seedTeam'])->name('agents.seed');

    Route::resource('agents', AgentController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    Route::resource('tasks', TaskController::class)
         ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    Route::post('tasks/{task}/submit', [TaskController::class, 'submit'])->name('tasks.submit');
    Route::post('tasks/{task}/approve', [TaskController::class, 'approve'])->name('tasks.approve');
    Route::post('tasks/{task}/reject', [TaskController::class, 'reject'])->name('tasks.reject');
    Route::post('tasks/{task}/result', [TaskController::class, 'saveResult'])->name('tasks.result');
    Route::post('tasks/{task}/run', [TaskController::class, 'run'])->name('tasks.run');
    Route::post('tasks/{task}/handoff', [TaskController::class, 'handoff'])->name('tasks.handoff');
});

require __DIR__.'/associacao.php';
require __DIR__.'/auth.php';

require __DIR__.'/manutencao.php';
