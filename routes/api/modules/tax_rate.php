<?php

use App\Http\Controllers\API\TaxRate\TaxRateActionsController;
use App\Http\Controllers\API\TaxRate\TaxRateCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('tax-rates')->group(function () {
    // CRUD operations
    Route::get('/', [TaxRateCrudController::class, 'index']);
    Route::get('/{id}', [TaxRateCrudController::class, 'show']);
    Route::post('/', [TaxRateCrudController::class, 'store']);
    Route::put('/{id}', [TaxRateCrudController::class, 'update']);

    // Actions
    Route::delete('/{id}', [TaxRateActionsController::class, 'destroy']);
});
