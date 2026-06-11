<?php

namespace ApiFinal\Routes\Api\Modules;

use App\Http\Controllers\Api\CancellationReasonController;
use Illuminate\Support\Facades\Route;

Route::prefix('cancelation-reasons')->group(function () {
    Route::get('/', [CancellationReasonController::class, 'index'])->name('index');
});
