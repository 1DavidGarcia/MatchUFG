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
        // ─── Ruta de login (para el middleware 'auth') ─────────────────────────
        // Cuando un usuario no autenticado accede a una ruta protegida,
        // se le redirige aquí.
        $middleware->redirectGuestsTo('/login');

        // ─── Ruta post-login (para el middleware 'guest') ──────────────────────
        // Cuando un usuario YA autenticado intenta entrar a /login o /registro,
        // Laravel lo manda aquí en vez de mostrar la welcome page.
        $middleware->redirectUsersTo('/productos');

        // ─── Alias del Middleware de RBAC ─────────────────────────────────────
        // Uso en rutas: Route::middleware(['auth', 'role:admin'])->...
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
