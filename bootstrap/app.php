<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Resolver de tenant: cada petición API identifica el tenant y establece la conexión por defecto
        $middleware->group('api', [
            \App\Http\Middleware\IdentifyTenant::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\App\Domain\Exceptions\DocumentImmutableException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['status' => [$e->getMessage()]],
            ], 422);
        });
    })->create();
