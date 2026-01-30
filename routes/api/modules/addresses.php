<?php
namespace App\Http\Controllers\Api\Address;

use App\Http\Controllers\Api\Address\AddressCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('addresses')->name('addresses.')->controller(AddressCrudController::class)->group(function () {
    Route::get('{id}', 'show')->name('show');
    Route::put('{id}', 'update')->name('update');
});
