<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Area\App\Http\Controllers\Admin\CountryController;
use Modules\Area\App\Http\Controllers\Admin\StateController;
use Modules\ContactMessage\App\Http\Controllers\Admin\ContactMessageController;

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
    //Contact Messages EndPoint
    Route::apiResource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    //Contact Messages EndPoint
});
