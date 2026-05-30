<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GatewayContainerController;
use App\Http\Controllers\Api\V1\GatewayTrackingLogController;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::prefix('gateway')->group(function () {
            Route::get('/containers', [GatewayContainerController::class, 'index']);
            Route::get('/containers/{id}', [GatewayContainerController::class, 'show']);

            Route::middleware('role:admin')->group(function () {
                Route::post('/containers', [GatewayContainerController::class, 'store']);
                Route::put('/containers/{id}', [GatewayContainerController::class, 'update']);
                Route::patch('/containers/{id}/archive', [GatewayContainerController::class, 'archive']);
                Route::delete('/containers/{id}', [GatewayContainerController::class, 'destroy']);
            });

            Route::get('/containers/{containerId}/tracking-logs', [GatewayTrackingLogController::class, 'index']);

            Route::middleware('role:admin')->group(function () {
                Route::post('/containers/{containerId}/tracking-logs', [GatewayTrackingLogController::class, 'store']);
            });
        });
    });
});
