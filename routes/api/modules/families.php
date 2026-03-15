<?php

use App\Http\Controllers\Api\Family\FamilyActionController;
use App\Http\Controllers\Api\Family\FamilyCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('families')->group(function () {
    // Read operations
    Route::get('/', [FamilyCrudController::class, 'index']);
    Route::get('/{id}', [FamilyCrudController::class, 'show']);

    // Write operations
    Route::post('/', [FamilyCrudController::class, 'store']);
    Route::put('/{id}', [FamilyCrudController::class, 'update']);
    Route::put('/{id}/toggle-status', [FamilyActionController::class, 'toggle']);
    Route::delete('/{id}', [FamilyCrudController::class, 'destroy']);
});
