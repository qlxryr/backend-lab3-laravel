<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/subscribers',\App\Http\Controllers\Api\SubscriberController::class);
Route::resource('/subscriptions', \App\Http\Controllers\Api\SubscriptionController::class);