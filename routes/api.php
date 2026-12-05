<?php

use App\Http\Controllers\Api\V1\AssignmentApiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\HealthCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)
    ->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::apiResource('assignments', AssignmentApiController::class)
        ->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::apiResource('assignments', AssignmentApiController::class)
            ->except(['index', 'show']);
    });
});
