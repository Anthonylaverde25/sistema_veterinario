<?php

use App\Http\Controllers\Api\StockMovement\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::prefix('stock-movements')->group(function () {
    Route::get('/', [StockMovementController::class, 'indexGlobal']);
    Route::post('/', [StockMovementController::class, 'store']);
    Route::post('/adjust-entry', [StockMovementController::class, 'adjustEntry']);
});
