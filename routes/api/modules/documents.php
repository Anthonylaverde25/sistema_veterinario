<?php

use App\Http\Controllers\Api\Document\DocumentCrudController;
use App\Http\Controllers\Api\Document\DocumentConvertController;
use Illuminate\Support\Facades\Route;

Route::apiResource('documents', DocumentCrudController::class);
Route::post('documents/{id}/convert', DocumentConvertController::class)->name('documents.convert');
