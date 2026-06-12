<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * Verifies that the authenticated user has access to the specified module
     * for their active company. Usage in routes:
     *
     *   Route::middleware(['auth:sanctum', 'module:pos'])->group(...)
     *
     * @param  string  $moduleCode  The module code to check (e.g., 'pos', 'sales')
     */
    public function handle(Request $request, Closure $next, string $moduleCode): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (! $user->hasModuleAccess($moduleCode)) {
            return response()->json([
                'message' => "You do not have access to the '{$moduleCode}' module for your active company.",
            ], 403);
        }

        return $next($request);
    }
}
