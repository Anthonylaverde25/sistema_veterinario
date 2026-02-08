<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaxType\TaxTypeCrudController;
use App\Http\Controllers\Api\TaxType\TaxTypeActionController;

Route::prefix('tax-types')->group(function () {
    // Read operations
    Route::get('/', [TaxTypeCrudController::class, 'index']);
    Route::get('/{id}', [TaxTypeCrudController::class, 'show']);

    // Write operations
    Route::post('/', [TaxTypeCrudController::class, 'store']);
    Route::put('/{id}', [TaxTypeCrudController::class, 'update']);
    Route::put('/{id}/toggle-status', [TaxTypeActionController::class, 'toggle']);
    Route::delete('/{id}', [TaxTypeCrudController::class, 'destroy']);
});
