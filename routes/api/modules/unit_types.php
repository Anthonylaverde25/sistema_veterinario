<?php

use App\Http\Controllers\Api\UnitType\UnitTypeCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('unit-types')->group(function () {
    // Read operations
    Route::get('/', [UnitTypeCrudController::class, 'index']);
    Route::get('/{id}', [UnitTypeCrudController::class, 'show']);

    // Write operations
    Route::post('/', [UnitTypeCrudController::class, 'store']);
    Route::put('/{id}', [UnitTypeCrudController::class, 'update']);
    Route::delete('/{id}', [UnitTypeCrudController::class, 'destroy']);
});
