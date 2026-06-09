<?php

use App\Http\Controllers\Api\Dashboard\AnalyticsController;
use Illuminate\Support\Facades\Route;


Route::prefix('dashboard')->group(function () {
  Route::get('pending-invoicing', [AnalyticsController::class, 'pendingInvoice']);
});