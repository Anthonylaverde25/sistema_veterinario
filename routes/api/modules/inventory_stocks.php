<?php

use App\Http\Controllers\Api\InventoryStock\InventoryStockCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('inventory-stocks')->group(function () {
    Route::get('/', [InventoryStockCrudController::class, 'index']);
    Route::get('/{id}', [InventoryStockCrudController::class, 'show']);
    Route::post('/', [InventoryStockCrudController::class, 'store']);
    Route::put('/{id}', [InventoryStockCrudController::class, 'update']);
    Route::delete('/{id}', [InventoryStockCrudController::class, 'destroy']);
});
