<?php

use App\Http\Controllers\Api\Document\DocumentCrudController;
use Illuminate\Support\Facades\Route;

Route::apiResource('documents', DocumentCrudController::class);
