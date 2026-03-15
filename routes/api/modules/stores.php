<?php

use App\Http\Controllers\Api\Store\StoreActionController;
use App\Http\Controllers\Api\Store\StoreCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('stores')->group(function () {
    // Read operations
    Route::get('/', [StoreCrudController::class, 'index']);
    Route::get('/{id}', [StoreCrudController::class, 'show']);

    // Write operations
    Route::post('/', [StoreCrudController::class, 'store']);
    Route::put('/{id}', [StoreCrudController::class, 'update']);
    Route::put('/{id}/toggle-status', [StoreActionController::class, 'toggle']);
    Route::delete('/{id}/addresses/{addressId}', [StoreActionController::class, 'removeAddress']);
    Route::delete('/{id}', [StoreCrudController::class, 'destroy']);
});
