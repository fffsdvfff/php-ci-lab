<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

// Автентифікація гостей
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

// Головна сторінка
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]));

// Маршрути завдань
Route::prefix('assignments')->name('assignments.')->group(function () {
    Route::get('/', [AssignmentController::class, 'index'])
        ->name('index');

    Route::get('/{id}', [AssignmentController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::middleware(['auth', 'assignment.access'])->group(function () {
        Route::get('/create', [AssignmentController::class, 'create'])
            ->name('create');

        Route::get('/{id}/edit', [AssignmentController::class, 'edit'])
            ->whereNumber('id')->name('edit');

        Route::post('/', [AssignmentController::class, 'store'])
            ->name('store');

        Route::match(['put', 'patch'], '/{id}', [AssignmentController::class, 'update'])
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [AssignmentController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});

// Маршрути курсів
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])
        ->name('index');

    Route::get('/{id}', [CourseController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::middleware(['auth', 'assignment.access'])->group(function () {
        Route::get('/create', [CourseController::class, 'create'])
            ->name('create');

        Route::get('/{id}/edit', [CourseController::class, 'edit'])
            ->whereNumber('id')->name('edit');

        Route::post('/', [CourseController::class, 'store'])
            ->name('store');

        Route::match(['put', 'patch'], '/{id}', [CourseController::class, 'update'])
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [CourseController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});

// Маршрути робіт студентів
Route::middleware('auth')
    ->prefix('submissions')
    ->name('submissions.')
    ->group(function () {
        Route::get('/', [SubmissionController::class, 'index'])
            ->name('index');

        Route::get('/create', [SubmissionController::class, 'create'])
            ->name('create');

        Route::get('/{id}', [SubmissionController::class, 'show'])
            ->whereNumber('id')->name('show');

        Route::post('/', [SubmissionController::class, 'store'])
            ->name('store');

        Route::get('/{id}/edit', [SubmissionController::class, 'edit'])
            ->whereNumber('id')->name('edit');

        Route::patch('/{id}/resubmit', [SubmissionController::class, 'resubmit'])
            ->whereNumber('id')->name('resubmit');

        Route::middleware('assignment.access')->group(function () {
            Route::post('/{id}/grade', [SubmissionController::class, 'grade'])
                ->whereNumber('id')->name('grade');

            Route::patch('/{id}/revision', [SubmissionController::class, 'returnForRevision'])
                ->whereNumber('id')->name('revision');

            Route::delete('/{id}', [SubmissionController::class, 'destroy'])
                ->whereNumber('id')->name('destroy');
        });
    });
