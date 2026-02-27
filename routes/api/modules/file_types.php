<?php

use App\Http\Controllers\Api\FileType\FileTypeCrudController;
use Illuminate\Support\Facades\Route;

Route::apiResource('file-types', FileTypeCrudController::class);
