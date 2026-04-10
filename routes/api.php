<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// Public routes (no authentication required)
require __DIR__ . '/api/public.php';

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    // Broadcasting channel auth — runs under /api/broadcasting/auth
    // IdentifyTenant is already in the 'api' middleware group (bootstrap/app.php)
    Broadcast::routes();

    require __DIR__ . '/api/private.php';
});
