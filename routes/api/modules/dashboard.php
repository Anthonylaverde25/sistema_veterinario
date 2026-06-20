<?php

use App\Http\Controllers\Api\Dashboard\AnalyticsController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->group(function () {
    Route::get('pending-invoicing', [AnalyticsController::class, 'pendingInvoice']);
    Route::get('monthly-payments', [AnalyticsController::class, 'monthlyPayments']);
    Route::get('pending-amount', [AnalyticsController::class, 'pendingAmount']);
    Route::get('incomplete-batches', [AnalyticsController::class, 'incompleteBatches']);
    Route::get('kpis', [AnalyticsController::class, 'kpis']);
    Route::get('sales-purchases', [AnalyticsController::class, 'salesPurchases']);
    Route::get('cash-flow', [AnalyticsController::class, 'cashFlow']);
});
