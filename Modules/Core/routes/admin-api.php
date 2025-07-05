<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\App\Http\Controllers\Admin\CoreConfigController;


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





    // config routes
    Route::controller(CoreConfigController::class)->name('configs.')->prefix('/configs')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
    });
    // config routes

});
