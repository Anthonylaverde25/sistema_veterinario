<?php

use App\Http\Controllers\Api\ItemReturnReasonController;
use App\Http\Controllers\Api\ItemSerialReturnController;
use Illuminate\Support\Facades\Route;

Route::prefix('item-return-reasons')->name('item-return-reasons.')->group(function () {
    Route::get('/', [ItemReturnReasonController::class, 'index'])->name('index');
});

Route::prefix('serial-returns')->name('serial-returns.')->group(function () {
    Route::get('/', [ItemSerialReturnController::class, 'index'])->name('index');
    Route::post('{id}/process', [ItemSerialReturnController::class, 'process'])->name('process');
});
