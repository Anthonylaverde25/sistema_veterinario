<?php

use App\Http\Controllers\Api\Mobile\MobileRouteController;
use Illuminate\Support\Facades\Route;

Route::prefix('mobile')->group(function () {
    Route::get('routes', [MobileRouteController::class, 'index'])->name('mobile.routes.index');
    Route::post('routes/{id}/status', [MobileRouteController::class, 'updateStatus'])->name('mobile.routes.update-status');
    Route::post('routes/{id}/documents/{documentId}/delivery-status', [MobileRouteController::class, 'updateDeliveryStatus'])->name('mobile.routes.update-delivery-status');
});
