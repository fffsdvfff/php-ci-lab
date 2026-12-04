<?php

use App\Http\Controllers\AssignmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]));

Route::prefix('assignments')->name('assignments.')->group(function () {
    Route::get('/', [AssignmentController::class, 'index'])
        ->name('index');

    Route::post('/', [AssignmentController::class, 'store'])
        ->middleware('assignment.access')
        ->name('store');

    Route::get('/{id}', [AssignmentController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});
