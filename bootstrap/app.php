<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Cria a aplicação e define a raiz do projeto
return Application::configure(basePath: dirname(__DIR__))
    // Regista as rotas web, os comandos Artisan e o endpoint usado para verificar a saúde da aplicação.
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Usa os cabeçalhos do proxy para reconhecer o IP, a porta e o protocolo originais do pedido.
        // '*' confia em qualquer proxy; restringe este valor se a aplicação puder receber tráfego não confiável diretamente.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Permite proteger rotas com o alias 'admin' em vez de referenciar a classe do middleware diretamente.
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Devolve erros em JSON para pedidos da API ou clientes que explicitamente esperam esse formato.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
