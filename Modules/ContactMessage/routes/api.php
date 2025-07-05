<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Modules\ContactMessage\App\Http\Controllers\Api\ContactMessageController;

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

Route::prefix('v1')->name('user-api.')->group(function () {
    //Contact Messages EndPoint
    Route::apiResource('contact-messages', ContactMessageController::class)->only(['store']);
    //Contact Messages EndPoint


    
});
