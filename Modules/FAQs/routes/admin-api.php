<?php

use Illuminate\Support\Facades\Route;
use Modules\FAQs\App\Http\Controllers\Admin\FaqController;
use Modules\FAQs\App\Http\Controllers\Admin\FaqTopicController;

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



    // topics routes
    /***********Trashed topics SoftDeletes**************/
    Route::controller(FaqTopicController::class)->prefix('faq-topics')->as('faq-topics.')->group(function () {
        Route::get('/trashed', 'getOnlyTrashed')->name('getOnlyTrashed');
        Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('/restore/{id}', 'restore')->name('restore');
    });
    /***********Trashed topics SoftDeletes**************/
    Route::apiResource('faq-topics', FaqTopicController::class);
    // topics routes

    // FAQs routes
    Route::get('/faqs/topic/{topic_id}', [FaqController::class, 'getByFaqTopicId'])->name('faqs.getByFaqTopicId');
    /***********Trashed FAQs SoftDeletes**************/
    Route::controller(FaqController::class)->prefix('faqs')->as('faqs.')->group(function () {
        Route::get('/trashed', 'getOnlyTrashed')->name('getOnlyTrashed');
        Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('/restore/{id}', 'restore')->name('restore');
    });
    /***********Trashed FAQs SoftDeletes**************/
    Route::apiResource('faqs', FaqController::class);
    // FAQs routes

});
