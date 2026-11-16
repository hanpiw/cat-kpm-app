<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Participant\DashboardController as ParticipantDashboardController;
use App\Http\Controllers\Participant\ExamAttemptController;

/*
|--------------------------------------------------------------------------
| Web Routes — CAT KPM
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('participant.dashboard');
    }
    return redirect()->route('login');
});

// Health check endpoint
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'connected';
    } catch (\Throwable $e) {
        $dbStatus = 'disconnected';
    }

    return response()->json([
        'status' => $dbStatus === 'connected' ? 'ok' : 'degraded',
        'database' => $dbStatus,
        'timezone' => config('app.timezone'),
        'timestamp' => now()->toIso8601String(),
    ], $dbStatus === 'connected' ? 200 : 503);
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated General Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Area Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Participant Management
    Route::post('/participants/{participant}/toggle', [ParticipantController::class, 'toggleStatus'])->name('participants.toggle');
    Route::resource('participants', ParticipantController::class);

    // Category Management
    Route::resource('categories', CategoryController::class)->except(['show', 'destroy']);

    // Question Bank Management
    Route::resource('questions', QuestionController::class)->except(['show']);

    // Exam Management
    Route::post('/exams/{exam}/toggle', [ExamController::class, 'toggleStatus'])->name('exams.toggle');
    Route::resource('exams', ExamController::class)->only(['index', 'edit', 'update']);

    // Exam Results & CSV Export
    Route::get('/results/export', [ResultController::class, 'exportCsv'])->name('results.export');
    Route::post('/results/{attempt}/regrade', [ResultController::class, 'regradeAttempt'])->name('results.regrade');
    Route::post('/results/{attempt}/reset', [ResultController::class, 'resetAttempt'])->name('results.reset');
    Route::get('/results/{attempt}', [ResultController::class, 'show'])->name('results.show');
    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
});

// Participant Area Routes
Route::middleware(['auth', 'role:participant'])->prefix('participant')->name('participant.')->group(function () {
    Route::get('/dashboard', [ParticipantDashboardController::class, 'index'])->name('dashboard');

    // Exam Flow
    Route::post('/exams/{exam}/start', [ExamAttemptController::class, 'start'])->name('exam.start');
    Route::get('/attempts/{attempt}', [ExamAttemptController::class, 'show'])->name('attempt.show');
    Route::get('/attempts/{attempt}/current', [ExamAttemptController::class, 'currentQuestion'])->name('attempt.current');
    Route::post('/attempts/{attempt}/answer', [ExamAttemptController::class, 'submitAnswer'])->name('attempt.answer');
    Route::post('/attempts/{attempt}/advance', [ExamAttemptController::class, 'advance'])->name('attempt.advance');
    Route::get('/attempts/{attempt}/result', [ExamAttemptController::class, 'result'])->name('attempt.result');
});
