<?php

use App\Http\Controllers\Api\Category\CategoryCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryCrudController::class, 'index']);
    Route::get('/{id}', [CategoryCrudController::class, 'show']);
    Route::post('/', [CategoryCrudController::class, 'store']);
    Route::put('/{id}', [CategoryCrudController::class, 'update']);
    Route::delete('/{id}', [CategoryCrudController::class, 'destroy']);
});
