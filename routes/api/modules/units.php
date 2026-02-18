<?php

use App\Http\Controllers\Api\Unit\UnitCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('units')->group(function () {
    Route::get('/', [UnitCrudController::class, 'index']);
    Route::get('/{id}', [UnitCrudController::class, 'show']);
    Route::post('/', [UnitCrudController::class, 'store']);
    Route::put('/{id}', [UnitCrudController::class, 'update']);
    Route::delete('/{id}', [UnitCrudController::class, 'destroy']);
});
