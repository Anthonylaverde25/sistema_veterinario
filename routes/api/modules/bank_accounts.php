<?php
namespace App\Http\Controllers\Api\BankAccounts;
use App\Http\Controllers\Api\BankAccounts\BankAccountCrudController;

use Illuminate\Support\Facades\Route;


Route::prefix('bank-accounts')->name('bank_accounts.')->controller(BankAccountCrudController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('{id}', 'show')->name('show');
    Route::put('{id}', 'update')->name('update');
    Route::delete('{id}', 'destroy')->name('destroy');
});
