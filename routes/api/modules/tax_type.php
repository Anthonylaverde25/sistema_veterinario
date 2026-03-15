<?php

use App\Http\Controllers\Api\TaxType\TaxTypeActionController;
use App\Http\Controllers\Api\TaxType\TaxTypeCrudController;
use Illuminate\Support\Facades\Route;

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
