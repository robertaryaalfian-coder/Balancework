<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskGoalController;
use App\Http\Controllers\WellbeingController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Guest Only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Onboarding & Profil
    Route::get('/onboarding', [ProfileController::class, 'edit'])->name('profile.onboarding');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Dashboard Intelligence & Balance Calculator
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/balance/calculate', [BalanceController::class, 'calculate'])->name('balance.calculate');
    Route::patch('/dashboard/recommendations/{id}', [DashboardController::class, 'updateRecommendation'])
        ->name('dashboard.recommendations.update');
    Route::patch('/dashboard/notifications/{id}/read', [DashboardController::class, 'markNotificationRead'])
        ->name('dashboard.notifications.read');

    // Modul 1: Aktivitas & Focus Logger
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::patch('/activities/{id}/status', [ActivityController::class, 'updateStatus'])->name('activities.status');
    Route::delete('/activities/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    Route::post('/focus/start', [ActivityController::class, 'startFocus'])->name('focus.start');
    Route::post('/focus/{logId}/stop', [ActivityController::class, 'stopFocus'])->name('focus.stop');

    // Modul 2: Tugas & Goals
    Route::get('/tasks-goals', [TaskGoalController::class, 'index'])->name('tasks.index');
    Route::post('/goals', [TaskGoalController::class, 'storeGoal'])->name('goals.store');
    Route::patch('/goals/{id}/progress', [TaskGoalController::class, 'updateGoalProgress'])->name('goals.progress');
    Route::delete('/goals/{id}', [TaskGoalController::class, 'destroyGoal'])->name('goals.destroy');
    Route::post('/tasks', [TaskGoalController::class, 'storeTask'])->name('tasks.store');
    Route::patch('/tasks/{id}/progress', [TaskGoalController::class, 'updateTaskProgress'])->name('tasks.progress');
    Route::delete('/tasks/{id}', [TaskGoalController::class, 'destroyTask'])->name('tasks.destroy');

    // Modul 3: Wellbeing & Rest Sessions
    Route::get('/wellbeing', [WellbeingController::class, 'index'])->name('wellbeing.index');
    Route::post('/wellbeing/assessment', [WellbeingController::class, 'storeAssessment'])->name('wellbeing.assessment.store');
    Route::post('/wellbeing/rest', [WellbeingController::class, 'storeRestSession'])->name('wellbeing.rest.store');
    Route::delete('/wellbeing/rest/{id}', [WellbeingController::class, 'destroyRestSession'])->name('wellbeing.rest.destroy');

    // Modul 4: AI Balance Advisor
    Route::get('/advisor', [AdvisorController::class, 'index'])->name('advisor.index');
    Route::post('/advisor/sessions', [AdvisorController::class, 'storeSession'])->name('advisor.sessions.store');
    Route::post('/advisor/sessions/{sessionId}/messages', [AdvisorController::class, 'sendMessage'])->name('advisor.messages.store');
    Route::post('/advisor/messages/{messageId}/recommend', [AdvisorController::class, 'saveRecommendation'])->name('advisor.messages.recommend');
    Route::patch('/advisor/sessions/{sessionId}/close', [AdvisorController::class, 'closeSession'])->name('advisor.sessions.close');
    Route::delete('/advisor/sessions/{sessionId}', [AdvisorController::class, 'destroySession'])->name('advisor.sessions.destroy');
});