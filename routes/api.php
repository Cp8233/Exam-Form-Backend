<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApiController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {

    Route::get('auth/profile', [AuthController::class, 'profile']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::post('exam/submit', [ApiController::class, 'submitForm']);
    Route::get('exam/my', [ApiController::class, 'myForm']);
    Route::post('exam/payment/initiate', [ApiController::class, 'initiatePayment']);
    Route::post('exam/payment/verify', [ApiController::class, 'verifyPayment']);

});
