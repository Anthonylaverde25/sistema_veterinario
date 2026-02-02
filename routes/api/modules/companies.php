<?php
namespace App\Http\Controllers\Api\Companies;
use App\Http\Controllers\Api\Companies\CompanyCrudController;
use App\Http\Controllers\Api\Companies\CompanyActionsController;
use Illuminate\Support\Facades\Route;


Route::prefix('companies')->name('companies.')->controller(CompanyCrudController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('{id}', 'show')->name('show');
    Route::put('{id}', 'update')->name('update');
    Route::delete('{id}', 'destroy')->name('destroy');
    Route::post('change-active-company', 'changeActiveCompany')->name('changeActiveCompany');
});

Route::prefix('companies')->name('companies.')->controller(CompanyActionsController::class)->group(function () {
    Route::post('{id}/addresses', 'addCompanyAddress')->name('addAddress');
    Route::post('{id}/contacts', 'addCompanyContact')->name('addContact');
    Route::post('/bank-accounts', 'addCompanyBankAccount')->name('addBankAccount');
    Route::patch('/change-default-address', 'changeDefaultAddress')->name('changeDefaultAddress');
    Route::patch('/change-default-contact', 'changeDefaultContact')->name('changeDefaultContact');
});
