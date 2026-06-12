<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Apply CORS headers globally so /broadcasting/auth and /api/* both work from the browser
        $middleware->prepend(\Illuminate\Http\Middleware\HandleCors::class);

        // Tenant resolution: every API request identifies the tenant and sets the default connection
        $middleware->group('api', [
            \App\Http\Middleware\IdentifyTenant::class,
        ]);

        // Route-level middleware aliases
        $middleware->alias([
            'module' => \App\Http\Middleware\CheckModuleAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\App\Domain\Exceptions\InsufficientStockException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => [
                    'stock_conflicts' => $e->getConflicts(),
                ],
            ], 422);
        });

        $exceptions->render(function (\App\Domain\Exceptions\DocumentImmutableException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['status' => [$e->getMessage()]],
            ], 422);
        });

        $exceptions->render(function (\App\Domain\Exceptions\CashRegisterClosedException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['cash_register' => [$e->getMessage()]],
            ], 422);
        });

        $exceptions->render(function (\App\Domain\Exceptions\CashRegisterAlreadyOpenException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['cash_register' => [$e->getMessage()]],
            ], 422);
        });

        $exceptions->render(function (\App\Domain\Exceptions\UncheckedMovementsException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['cash_register' => [$e->getMessage()]],
            ], 422);
        });
    })->create();
