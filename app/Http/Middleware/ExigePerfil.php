<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExigePerfil
{
    /**
     * Uso nas rotas: ->middleware('perfil:financeiro') ou ->middleware('perfil:administrador').
     * O administrador sempre passa; os demais só se o perfil estiver na lista.
     * Quem não tem perfil recebe 403 (acesso negado).
     */
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->perfil) {
            abort(403, 'Acesso negado.');
        }

        if ($usuario->perfil !== 'administrador' && ! in_array($usuario->perfil, $perfis, true)) {
            abort(403, 'Acesso negado.');
        }

        return $next($request);
    }
}