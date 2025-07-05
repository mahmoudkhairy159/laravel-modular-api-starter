<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Area\App\Http\Controllers\Admin\CityController;
use Modules\Area\App\Http\Controllers\Admin\CountryController;
use Modules\Area\App\Http\Controllers\Admin\StateController;

/*
    |--------------------------------------------------------------------------
    | API Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register API routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | is assigned the "api" middleware group. Enjoy building your API!
    |
*/

Route::prefix('v1')->name('admin-api.')->group(function () {



    // Countries routes
    /***********Trashed Countries SoftDeletes**************/
    Route::controller(CountryController::class)->prefix('countries')->as('countries.')->group(function () {
        Route::get('/trashed', 'getOnlyTrashed')->name('getOnlyTrashed');
        Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('/restore/{id}', 'restore')->name('restore');
    });
    /***********Trashed Countries SoftDeletes**************/
    Route::apiResource('countries', CountryController::class);
    // Countries routes

    // States routes
    Route::get('/states/country/{country_id}', [StateController::class, 'getByCountryId'])->name('states.getByCountryId');
    /***********Trashed States SoftDeletes**************/
    Route::controller(StateController::class)->prefix('states')->as('states.')->group(function () {
        Route::get('/trashed', 'getOnlyTrashed')->name('getOnlyTrashed');
        Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('/restore/{id}', 'restore')->name('restore');
    });
    /***********Trashed States SoftDeletes**************/
    Route::apiResource('states', StateController::class);
    // States routes

     // Cities routes
     Route::get('/cities/country/{country_id}', [CityController::class, 'getByCountryId'])->name('cities.getByCountryId');
     Route::get('/cities/state/{state_id}', [CityController::class, 'getByStateId'])->name('cities.getByStateId');
     /***********Trashed Cities SoftDeletes**************/
     Route::controller(CityController::class)->prefix('cities')->as('cities.')->group(function () {
         Route::get('/trashed', 'getOnlyTrashed')->name('getOnlyTrashed');
         Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
         Route::post('/restore/{id}', 'restore')->name('restore');
     });
     /***********Trashed States SoftDeletes**************/
     Route::apiResource('cities', CityController::class);
     // Cities routes

});
