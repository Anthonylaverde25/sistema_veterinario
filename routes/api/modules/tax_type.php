<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TaxType\TaxTypeCrudController;
use App\Http\Controllers\API\TaxType\TaxTypeActionsController;

Route::prefix('tax-types')->group(function () {
    // CRUD operations
    Route::get('/', [TaxTypeCrudController::class, 'index']);
    Route::get('/{id}', [TaxTypeCrudController::class, 'show']);
    Route::post('/', [TaxTypeCrudController::class, 'store']);
    Route::put('/{id}', [TaxTypeCrudController::class, 'update']);

    // Actions
    Route::delete('/{id}', [TaxTypeActionsController::class, 'destroy']);
});
