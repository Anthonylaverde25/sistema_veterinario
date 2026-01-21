<?php
namespace App\Http\Controllers\Api\Roles;
use App\Http\Controllers\Api\Roles\RoleCrudController;

use Illuminate\Support\Facades\Route;


Route::prefix('roles')->name('roles.')->controller(RoleCrudController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('{id}', 'show')->name('show');
    Route::put('{id}', 'update')->name('update');
    Route::delete('{id}', 'destroy')->name('destroy');
});
