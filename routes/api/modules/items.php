<?php

use App\Http\Controllers\Api\Item\ItemActionsController;
use App\Http\Controllers\Api\Item\ItemCrudController;
use App\Http\Controllers\Api\StockMovement\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::prefix('items')->group(function () {
    Route::get('/low-stock', [ItemActionsController::class, 'lowStock']);
    Route::get('/suppliers-matrix', [ItemActionsController::class, 'suppliersMatrix']);
    Route::get('/pending-serialization', [ItemActionsController::class, 'pendingSerialization']);
    Route::get('/serials', [ItemActionsController::class, 'serialsList']);

    Route::get('/', [ItemCrudController::class, 'index']);
    Route::get('/search', [ItemCrudController::class, 'search']);
    Route::get('/{id}', [ItemCrudController::class, 'show']);
    Route::post('/', [ItemCrudController::class, 'store']);
    Route::put('/{id}', [ItemCrudController::class, 'update']);
    Route::delete('/{id}', [ItemCrudController::class, 'destroy']);

    // Actions
    Route::patch('/{id}/stock-alert', [ItemActionsController::class, 'updateStockAlert']);
    Route::get('/{id}/stock-availability', [ItemActionsController::class, 'stockAvailability']);
    Route::get('/{id}/stock-movements', [StockMovementController::class, 'index']);
    Route::post('/{id}/register-serials', [ItemActionsController::class, 'registerSerials']);
    // Route::get('/low-stock', [ItemActionsController::class, 'lowStock']);
});
