<?php

namespace ApiFinal\Routes\Api\Modules;

use App\Http\Controllers\Api\RectificationTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('rectification-types')->group(function () {
    Route::get('/', [RectificationTypeController::class, 'index'])->name('index');
});
