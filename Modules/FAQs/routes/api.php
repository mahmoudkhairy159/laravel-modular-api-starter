<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\FAQs\App\Http\Controllers\Api\FaqController;
use Modules\FAQs\App\Http\Controllers\Api\FaqTopicController;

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

    // topics routes
    Route::apiResource('faq-topics', FaqTopicController::class)->only(['index', 'show']);
    // topics routes


    // FAQs routes
    Route::controller(FaqController::class)->name('faqs.')->prefix('/faqs')->group(function () {
        Route::get('/topic/{topic_id}', 'getByFaqTopicId')->name('getByFaqTopicId');
        Route::get('/{id}', 'show')->name('show');
    });
    // FAQs routes
});
