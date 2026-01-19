<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Main Orchestrator)
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| Routes are organized into:
|   - public.php: Routes accessible without authentication
|   - private.php: Routes requiring authentication (auth:sanctum)
|
*/

// Public routes (no authentication required)
require __DIR__ . '/api/public.php';

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    require __DIR__ . '/api/private.php';
});
