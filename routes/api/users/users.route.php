<?php

use App\Http\Controllers\Api\Users\{UserCrudController, UserActionsController};
use Illuminate\Support\Facades\Route;

// CRUD Routes
Route::apiResource('users', UserCrudController::class);

// Actions Routes
Route::post('users/{id}/activate', [UserActionsController::class, 'activate']);
Route::post('users/{id}/deactivate', [UserActionsController::class, 'deactivate']);
