<?php
namespace App\Http\Controllers\Api\Roles;
use App\Http\Controllers\Api\Roles\RoleCrudController;

use Illuminate\Support\Facades\Route;

Route::resource('roles', RoleCrudController::class);