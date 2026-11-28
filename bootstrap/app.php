<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Apelido usado nas rotas: ->middleware('perfil:financeiro')
        $middleware->alias([
            'perfil' => \App\Http\Middleware\ExigePerfil::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();