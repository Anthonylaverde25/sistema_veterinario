<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TaxRate\TaxRateCrudController;
use App\Http\Controllers\API\TaxRate\TaxRateActionsController;

Route::prefix('tax-rates')->group(function () {
    // CRUD operations
    Route::get('/', [TaxRateCrudController::class, 'index']);
    Route::get('/{id}', [TaxRateCrudController::class, 'show']);
    Route::post('/', [TaxRateCrudController::class, 'store']);
    Route::put('/{id}', [TaxRateCrudController::class, 'update']);

    // Actions
    Route::delete('/{id}', [TaxRateActionsController::class, 'destroy']);
});
