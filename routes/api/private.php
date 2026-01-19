<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Private API Routes (Protected)
|--------------------------------------------------------------------------
|
| All routes in this file require authentication (auth:sanctum middleware).
| The middleware is applied in the parent api.php file.
|
*/

// Logout (requires authentication)
Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Users module
require __DIR__ . '/modules/users.php';

// Add other protected module routes here...
// require __DIR__ . '/modules/departments.php';
// require __DIR__ . '/modules/companies.php';
// require __DIR__ . '/modules/bank_accounts.php';