<?php

use App\Http\Controllers\Api\V1\Pos\PosCheckoutController;
use App\Http\Controllers\Api\V1\Pos\PosItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('pos')->group(function () {
    Route::get('catalog', [PosItemController::class, 'index'])->name('pos.catalog.index');
    Route::post('checkout', [PosCheckoutController::class, 'store'])->name('pos.checkout.store');
    Route::post('cashier/unlock', [\App\Http\Controllers\Api\Auth\PosAuthController::class, 'unlockCashier'])->name('pos.cashier.unlock');
});
