<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SubmissionController;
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

    Route::get('/{id}', [AssignmentController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::middleware('assignment.access')->group(function () {
        Route::post('/', [AssignmentController::class, 'store'])
            ->name('store');

        Route::match(['put', 'patch'], '/{id}', [AssignmentController::class, 'update'])
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [AssignmentController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});

Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])
        ->name('index');

    Route::get('/{id}', [CourseController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::middleware('assignment.access')->group(function () {
        Route::post('/', [CourseController::class, 'store'])
            ->name('store');

        Route::match(['put', 'patch'], '/{id}', [CourseController::class, 'update'])
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [CourseController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});

Route::prefix('submissions')->name('submissions.')->group(function () {
    Route::get('/', [SubmissionController::class, 'index'])
        ->name('index');

    Route::get('/{id}', [SubmissionController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::post('/', [SubmissionController::class, 'store'])
        ->name('store');

    Route::patch('/{id}/resubmit', [SubmissionController::class, 'resubmit'])
        ->whereNumber('id')->name('resubmit');

    Route::middleware('assignment.access')->group(function () {
        Route::post('/{id}/grade', [SubmissionController::class, 'grade'])
            ->whereNumber('id')->name('grade');

        Route::patch('/{id}/revision', [SubmissionController::class, 'returnForRevision'])
            ->whereNumber('id')->name('revision');
    });
});
