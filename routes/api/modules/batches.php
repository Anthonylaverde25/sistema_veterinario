<?php

use App\Http\Controllers\Api\Batch\BatchCrudController;
use Illuminate\Support\Facades\Route;

Route::apiResource('batches', BatchCrudController::class)->only(['index', 'show', 'update']);
