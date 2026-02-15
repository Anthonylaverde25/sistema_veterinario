<?php

use App\Http\Controllers\Api\CurrencyController;
use Illuminate\Support\Facades\Route;

Route::get('currencies', [CurrencyController::class, 'index'])->name('currencies.index');
