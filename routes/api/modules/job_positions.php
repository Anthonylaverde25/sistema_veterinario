<?php

use App\Http\Controllers\Api\JobPosition\JobPositionCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('job-positions')->group(function () {
    Route::get('/', [JobPositionCrudController::class, 'index']);
});
