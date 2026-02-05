<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\NumberSeries\NumberSeriesCrudController;
use App\Http\Controllers\API\NumberSeries\NumberSeriesActionsController;

Route::prefix('number-series')->group(function () {
    // CRUD operations
    Route::get('/', [NumberSeriesCrudController::class, 'index']);
    Route::get('/{id}', [NumberSeriesCrudController::class, 'show']);
    Route::post('/', [NumberSeriesCrudController::class, 'store']);
    Route::put('/{id}', [NumberSeriesCrudController::class, 'update']);

    // Actions
    Route::delete('/{id}', [NumberSeriesActionsController::class, 'destroy']);
});
