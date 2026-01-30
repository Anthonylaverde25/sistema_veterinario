<?php

use App\Http\Controllers\Api\Contacts\ContactCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('contacts')->name('contacts.')->controller(ContactCrudController::class)->group(function () {
    Route::get('{id}', 'show')->name('show');
    Route::put('{id}', 'update')->name('update');
});
