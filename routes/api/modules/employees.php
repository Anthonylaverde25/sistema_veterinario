<?php

use App\Http\Controllers\Api\Employee\EmployeeCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('employees')->group(function () {
    Route::get('/', [EmployeeCrudController::class, 'index']);
    Route::get('/{id}', [EmployeeCrudController::class, 'show']);
    Route::post('/', [EmployeeCrudController::class, 'store']);
    Route::put('/{id}', [EmployeeCrudController::class, 'update']);
    Route::delete('/{id}', [EmployeeCrudController::class, 'destroy']);
});
