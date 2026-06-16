<?php

use App\Http\Controllers\Api\Partner\PartnerCrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('partners')->group(function () {
    // Read operations
    Route::get('/', [PartnerCrudController::class, 'index']);
    Route::get('/suppliers', [PartnerCrudController::class, 'suppliers']);
    Route::get('/{id}', [PartnerCrudController::class, 'show']);
    Route::get('/{id}/financial-summary', [PartnerCrudController::class, 'financialSummary']);

    // Write operations
    Route::post('/', [PartnerCrudController::class, 'store']);
    Route::put('/{id}', [PartnerCrudController::class, 'update']);
    Route::delete('/{id}', [PartnerCrudController::class, 'destroy']);
});
