<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);

// JSON endpoints used by the Ajax front-end
Route::prefix('api')->group(function () {
    Route::get('state', [DashboardController::class, 'state']);
    Route::get('report', [DashboardController::class, 'report']);

    Route::post('categories', [CategoryController::class, 'store']);
    Route::patch('categories/{category}', [CategoryController::class, 'update']);
    Route::delete('categories/{category}', [CategoryController::class, 'destroy']);

    Route::post('devices', [DeviceController::class, 'store']);
    Route::delete('devices/{device}', [DeviceController::class, 'destroy']);

    Route::post('rentals', [RentalController::class, 'start']);
    Route::post('rentals/{rental}/stop', [RentalController::class, 'stop']);
    Route::post('rentals/{rental}/payments', [RentalController::class, 'pay']);
});
