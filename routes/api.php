<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PayhereController;

Route::post('/payment-notify', [OrderController::class, 'handlePaymentNotification']);
Route::post('/generate-payment-data', [PayhereController::class, 'generatePaymentData']);
Route::get('/all-orders', [OrderController::class, 'getAllOrders']);
