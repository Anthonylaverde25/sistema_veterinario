<?php

use App\Http\Controllers\Api\Document\DocumentConvertController;
use App\Http\Controllers\Api\Document\DocumentCrudController;
use App\Http\Controllers\Api\Document\DocumentPaymentController;
use App\Http\Controllers\Api\Document\DocumentRectifyController;
use Illuminate\Support\Facades\Route;

Route::get('documents/accounting', [DocumentCrudController::class, 'accounting'])->name('documents.accounting');
Route::apiResource('documents', DocumentCrudController::class);
Route::post('documents/batch-convert', \App\Http\Controllers\Api\Document\DocumentBatchConvertController::class)->name('documents.batch-convert');
Route::post('documents/{id}/convert', DocumentConvertController::class)->name('documents.convert');
Route::post('documents/{id}/convert-to-purchase', \App\Http\Controllers\Api\Document\DocumentConvertToPurchaseController::class)->name('documents.convert-to-purchase');
Route::post('documents/{id}/duplicate', \App\Http\Controllers\Api\Document\DocumentDuplicateController::class)->name('documents.duplicate');
Route::post('documents/{id}/rectify', DocumentRectifyController::class)->name('documents.rectify');
Route::get('documents/{id}/payments', [DocumentPaymentController::class, 'index'])->name('documents.payments.index');
Route::post('documents/{id}/payments', [DocumentPaymentController::class, 'store'])->name('documents.payments.store');
