<?php

// Authentication module (public routes)
require __DIR__.'/modules/auth.php';

use App\Http\Controllers\Api\Auth\PosAuthController;
use Illuminate\Support\Facades\Route;

// POS Auth Exchange
Route::post('pos/auth/authenticate', [PosAuthController::class, 'authenticateWithToken'])->name('pos.auth.authenticate');

// Add other public routes here...
