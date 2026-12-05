<?php

use App\Http\Controllers\Api\AssignmentApiController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Публічні маршрути
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/assignments', [AssignmentApiController::class, 'index']);
    Route::get('/assignments/{assignment}', [AssignmentApiController::class, 'show']);

    // Захищені маршрути
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/assignments', [AssignmentApiController::class, 'store']);

        Route::put('/assignments/{assignment}', [AssignmentApiController::class, 'update']);

        Route::delete('/assignments/{assignment}', [AssignmentApiController::class, 'destroy']);

    });
});
