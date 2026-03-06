<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DocumentTypes\DocumentTypeCrudController;
use App\Http\Controllers\API\DocumentTypes\DocumentTypeActionsController;

Route::prefix('document-types')->group(function () {
    Route::get('/', [DocumentTypeCrudController::class, 'index']);
    Route::get('/by-category/{category}', [DocumentTypeActionsController::class, 'indexByCategory']);
    Route::get('/{code}/statuses', [DocumentTypeActionsController::class, 'statusesByCode']);
    Route::get('/{id}', [DocumentTypeCrudController::class, 'show']);
});
