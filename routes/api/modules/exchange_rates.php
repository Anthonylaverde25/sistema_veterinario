<?php

use App\Http\Controllers\Api\ExchangeRateController;
use Illuminate\Support\Facades\Route;

Route::get('exchange-rates', [ExchangeRateController::class, 'index'])->name('exchange_rates.index');
