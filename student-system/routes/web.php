<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

// ── Root redirect ───────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect('/dashboard')
            : redirect('/student/dashboard');
    }
    return redirect('/login');
});

// ── Guest-only routes (login & signup) ──────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/signup',  [AuthController::class, 'showSignup']);
    Route::post('/signup', [AuthController::class, 'signup']);
});

// ── Authenticated routes ────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ── Admin-only routes ───────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::get('/dashboard', [StudentController::class, 'dashboard']);
        Route::post('/notifications/clear', [StudentController::class, 'clearNotifications'])->name('notifications.clear');
        Route::post('/notifications/seen', [StudentController::class, 'markNotificationsSeen'])->name('notifications.seen');
        Route::post('/notifications/dismiss', [StudentController::class, 'dismissNotification'])->name('notifications.dismiss');

        // Students CRUD
        Route::get('/students',             [StudentController::class, 'index']);
        Route::get('/students/create',      [StudentController::class, 'create']);
        Route::post('/students',            [StudentController::class, 'store']);
        Route::get('/students/{id}/edit',   [StudentController::class, 'edit']);
        Route::put('/students/{id}',        [StudentController::class, 'update']);
        Route::delete('/students/{id}',     [StudentController::class, 'destroy']);

        // Exports
        Route::get('/students/export/csv',  [StudentController::class, 'exportCsv']);
        Route::get('/students/export/pdf',  [StudentController::class, 'exportPdf']);
    });

    // ── Student-only routes ─────────────────────────────────
    Route::middleware('role:student')->group(function () {
        Route::get('/student/dashboard', [AuthController::class, 'studentDashboard']);
    });
});
