<?php

use App\Http\Controllers\DepartmentCrudController;
use Illuminate\Support\Facades\Route;

Route::apiResource('departments', DepartmentCrudController::class);
