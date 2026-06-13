<?php

namespace ApiFinal\Routes\Api\Modules;

use App\Http\Controllers\Api\RectificationModalityController;
use Illuminate\Support\Facades\Route;

Route::prefix('rectification-modalities')->group(function () {
    Route::get('/', [RectificationModalityController::class, 'index'])->name('index');
});
