<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Public)
|--------------------------------------------------------------------------
|
| These routes are accessible without authentication.
|
*/

Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
