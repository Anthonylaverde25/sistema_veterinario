<?php

use Illuminate\Support\Facades\Route;

// Public routes (no authentication required)
require __DIR__ . '/api/public.php';

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    require __DIR__ . '/api/private.php';
    require __DIR__ . '/api/private.php';
});
