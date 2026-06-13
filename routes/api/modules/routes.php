<?php

use App\Http\Controllers\Api\Route\RouteController;
use Illuminate\Support\Facades\Route;

Route::apiResource('routes', RouteController::class);
Route::post('routes/{id}/assign', [RouteController::class, 'assignDocuments'])->name('routes.assign');
Route::post('routes/{id}/status', [RouteController::class, 'updateStatus'])->name('routes.update-status');
Route::post('routes/{id}/documents/{documentId}/delivery-status', [RouteController::class, 'updateDeliveryStatus'])->name('routes.update-delivery-status');
