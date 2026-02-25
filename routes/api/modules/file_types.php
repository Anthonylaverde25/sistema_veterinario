<?php

use App\Http\Controllers\Api\V1\FileTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('file-types', FileTypeController::class);
