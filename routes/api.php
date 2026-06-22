<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HeartbeatController;
use App\Http\Controllers\Api\TransactionSyncController;
use App\Http\Controllers\Api\ConfigSyncController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeviceAuthController;
use App\Http\Controllers\Api\ProductSyncController;
use App\Http\Controllers\Api\ReceiptController;
use App\Http\Controllers\Api\BarcodeController;




Route::prefix('device')->group(function () {
    Route::post('/login', [DeviceAuthController::class, 'login']);
    Route::post('/heartbeat', [HeartbeatController::class, 'store']);
    Route::post('/transactions', [TransactionSyncController::class, 'store']);
    Route::get('/config/{device}', [ConfigSyncController::class, 'show']);
    
    Route::get('/products', [ProductSyncController::class, 'index']);
});

Route::get('/receipt/{transaction}', [ReceiptController::class, 'show']);
Route::get('/barcode/search', [BarcodeController::class, 'search']);

Route::prefix('device')->group(function () {
    Route::post('/login', [DeviceAuthController::class, 'login']);

    Route::middleware('device.token')->group(function () {
        Route::post('/heartbeat', [HeartbeatController::class, 'store']);
        Route::post('/transactions', [TransactionSyncController::class, 'store']);
        Route::get('/products', [ProductSyncController::class, 'index']);
        Route::get('/config', [ConfigSyncController::class, 'show']);
    });
});

Route::get('/barcode/search', [BarcodeController::class, 'search']);
Route::get('/receipt/{transaction}', [ReceiptController::class, 'show']);

