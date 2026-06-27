<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\PosAuthController;
use Illuminate\Support\Facades\Route;

// Pos Auth
Route::get('pos/auth/launch-token', [PosAuthController::class, 'generateLaunchToken'])->name('pos.auth.launch-token');

// Authenticated session (requires authentication)
Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');
Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::get('auth/modules', [AuthController::class, 'modules'])->name('auth.modules');

// Users module
require __DIR__.'/modules/users.php';
require __DIR__.'/modules/roles.php';
require __DIR__.'/modules/bank_accounts.php';
require __DIR__.'/modules/companies.php';
require __DIR__.'/modules/addresses.php';
require __DIR__.'/modules/contacts.php';
require __DIR__.'/modules/payment_methods.php';
require __DIR__.'/modules/stores.php';
require __DIR__.'/modules/document_types.php';
require __DIR__.'/modules/number_series.php';
require __DIR__.'/modules/tax_type.php';
require __DIR__.'/modules/tax_rate.php';
require __DIR__.'/modules/families.php';
require __DIR__.'/modules/partners.php';
require __DIR__.'/modules/employees.php';
require __DIR__.'/modules/job_positions.php';
require __DIR__.'/modules/currencies.php';
require __DIR__.'/modules/exchange_rates.php';
require __DIR__.'/modules/unit_types.php';
require __DIR__.'/modules/units.php';
require __DIR__.'/modules/categories.php';
require __DIR__.'/modules/items.php';
require __DIR__.'/modules/inventory_stocks.php';
require __DIR__.'/modules/stock_movements.php';
require __DIR__.'/modules/batches.php';
require __DIR__.'/modules/departments.php';
require __DIR__.'/modules/file_types.php';
require __DIR__.'/modules/files.php';
require __DIR__.'/modules/documents.php';
require __DIR__.'/modules/routes.php';
require __DIR__.'/modules/pos.php';
require __DIR__.'/modules/cash_registers.php';
require __DIR__.'/modules/cancellation_reason.php';
require __DIR__.'/modules/rectification_type.php';
require __DIR__.'/modules/rectification_modality.php';
require __DIR__.'/modules/item_serial_returns.php';
require __DIR__.'/modules/dashboard.php';
