<?php

use App\Http\Controllers\Api\Users\UserActionsController;
use App\Http\Controllers\Api\Users\UserCrudController;
use Illuminate\Support\Facades\Route;

// CRUD Routes
Route::apiResource('users', UserCrudController::class);

// Action Routes
Route::post('users/{id}/activate', [UserActionsController::class, 'activate'])
    ->name('users.activate');

Route::post('users/{id}/deactivate', [UserActionsController::class, 'deactivate'])
    ->name('users.deactivate');

Route::post('users/{id}/associate-employees', [UserActionsController::class, 'associateEmployees'])
    ->name('users.associate-employees');

