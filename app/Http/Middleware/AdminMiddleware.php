<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se existe sessão iniciada e se o utilizador tem autorização administrativa.
        if (!auth()->check() || !auth()->user()->admin) {
            abort(403, 'Não tens permissões para aceder a esta página.');
        }

        return $next($request);
    }
}
