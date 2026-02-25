<?php

use App\Http\Controllers\Api\V1\FileController;
use Illuminate\Support\Facades\Route;

// File specific routes (must be before polymorphic ones to avoid being caught by {fileable_type}/{fileable_id})
Route::delete('files/{file}', [FileController::class, 'destroy']);
Route::get('files/{file}/download', [FileController::class, 'download']);
Route::get('files/{file}/view', [FileController::class, 'view']);
Route::get('files/{file}/preview-json', [FileController::class, 'previewJson']);

// Polymorphic routes
Route::get('files/{fileable_type}/{fileable_id}', [FileController::class, 'index']);
Route::post('files/{fileable_type}/{fileable_id}', [FileController::class, 'store']);
