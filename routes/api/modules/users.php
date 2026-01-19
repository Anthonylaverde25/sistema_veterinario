<?php

use App\Http\Controllers\Api\Users\{UserCrudController, UserActionsController};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Users Module Routes (Protected)
|--------------------------------------------------------------------------
|
| All routes in this file require authentication (auth:sanctum middleware).
| The middleware is applied in the parent route file.
|
*/

// CRUD Routes
Route::apiResource('users', UserCrudController::class);

// Action Routes
Route::post('users/{id}/activate', [UserActionsController::class, 'activate'])
    ->name('users.activate');

Route::post('users/{id}/deactivate', [UserActionsController::class, 'deactivate'])
    ->name('users.deactivate');
