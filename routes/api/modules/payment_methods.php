<?php

use App\Http\Controllers\API\PaymentMethods\PaymentMethodActionsController;
use App\Http\Controllers\API\PaymentMethods\PaymentMethodCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment-methods')->group(function () {
    // Read operations
    Route::get('/', [PaymentMethodCrudController::class, 'index']);
    Route::get('/{id}', [PaymentMethodCrudController::class, 'show']);

    // Write operations
    Route::post('/', [PaymentMethodActionsController::class, 'store']);
    Route::put('/{id}', [PaymentMethodCrudController::class, 'update']);
    Route::put('/{id}/toggle-status', [PaymentMethodActionsController::class, 'toggle']);
    Route::delete('/{id}', [PaymentMethodActionsController::class, 'destroy']);
});
