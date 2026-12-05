<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\Web\AssignmentController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SentryTestController;
use App\Http\Controllers\Web\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', HomeController::class)->name('home');

Route::get('/health', HealthCheckController::class)
    ->name('health');

// Маршрути завдань і курсів
Route::middleware(['auth', 'assignment.access'])->group(function () {
    Route::resource('assignments', AssignmentController::class)
        ->except(['index', 'show']);

    Route::resource('courses', CourseController::class)
        ->except(['index', 'show']);
});

Route::resource('assignments', AssignmentController::class)
    ->only(['index', 'show']);

Route::resource('courses', CourseController::class)
    ->only(['index', 'show']);

// Маршрути студентських робіт
Route::middleware('auth')->group(function () {
    Route::resource('submissions', SubmissionController::class)
        ->except(['update', 'destroy']);

    Route::patch('/submissions/{submission}/resubmit',
        [SubmissionController::class, 'resubmit'])
        ->name('submissions.resubmit');

    Route::middleware('assignment.access')->group(function () {
        Route::post('/submissions/{submission}/grade',
            [SubmissionController::class, 'grade'])
            ->name('submissions.grade');

        Route::patch('/submissions/{submission}/revision',
            [SubmissionController::class, 'returnForRevision'])
            ->name('submissions.revision');

        Route::resource('submissions', SubmissionController::class)
            ->only(['destroy']);

        Route::get('/sentry-test', SentryTestController::class)
            ->middleware('auth')
            ->name('sentry.test');
    });
});
