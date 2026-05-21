<?php

use App\Http\Controllers\Api\V1\CashRegister\CashRegisterController;
use Illuminate\Support\Facades\Route;

Route::prefix('cash-registers')->group(function () {
    Route::get('/', [CashRegisterController::class, 'index'])->name('cash-registers.index');
    Route::post('/', [CashRegisterController::class, 'store'])->name('cash-registers.store');
    Route::get('/sessions/current', [CashRegisterController::class, 'currentSession'])->name('cash-registers.sessions.current');
    Route::post('/sessions/open', [CashRegisterController::class, 'openSession'])->name('cash-registers.sessions.open');
    Route::post('/sessions/close', [CashRegisterController::class, 'closeSession'])->name('cash-registers.sessions.close');
    Route::post('/movements', [CashRegisterController::class, 'recordMovement'])->name('cash-registers.movements.record');
    Route::patch('/movements/{id}/toggle-checked', [CashRegisterController::class, 'toggleChecked'])->name('cash-registers.movements.toggle-checked');
});
