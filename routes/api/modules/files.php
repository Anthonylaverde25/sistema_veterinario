<?php

use App\Http\Controllers\Api\File\FileCrudController;
use Illuminate\Support\Facades\Route;

// File specific routes (must be before polymorphic ones to avoid being caught by {fileable_type}/{fileable_id})
Route::delete('files/{file}', [FileCrudController::class, 'destroy']);
Route::get('files/{file}/download', [FileCrudController::class, 'download']);
Route::get('files/{file}/view', [FileCrudController::class, 'view']);
Route::get('files/{file}/preview-json', [FileCrudController::class, 'previewJson']);

// Polymorphic routes
Route::get('files/{fileable_type}/{fileable_id}', [FileCrudController::class, 'index']);
Route::post('files/{fileable_type}/{fileable_id}', [FileCrudController::class, 'store']);
