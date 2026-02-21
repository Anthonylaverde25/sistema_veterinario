<?php

use App\Http\Controllers\Api\Item\ItemActionsController;
use App\Http\Controllers\Api\Item\ItemCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('items')->group(function () {
    Route::get('/', [ItemCrudController::class, 'index']);
    Route::get('/{id}', [ItemCrudController::class, 'show']);
    Route::post('/', [ItemCrudController::class, 'store']);
    Route::put('/{id}', [ItemCrudController::class, 'update']);
    Route::delete('/{id}', [ItemCrudController::class, 'destroy']);

    // Actions
    Route::patch('/{id}/stock-alert', [ItemActionsController::class, 'updateStockAlert']);
});
