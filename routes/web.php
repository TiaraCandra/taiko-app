<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ForgotPasswordController;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Guest Only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Login dengan Google (OAuth)
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Alur Lupa Password & Reset Sandi via Webhook & SMTP
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // 1. Menu Ringkasan Eksekutif (Dashboard)
    Route::get('/dashboard', function (Request $request) {
        $surveys = Survey::where('user_id', Auth::id())->latest()->get();
        $selectedId = $request->query('survey_id');
        $activeSurvey = $selectedId
            ? $surveys->firstWhere('id', $selectedId) ?? $surveys->first()
            : $surveys->first();

        return view('dashboard', compact('surveys', 'activeSurvey'));
    })->name('dashboard');

    // 2. Menu Titik Kritis & Rekomendasi Aksi (Memanggil file recommendation.blade.php)
    Route::get('/recommendations', function (Request $request) {
        $surveys = Survey::where('user_id', Auth::id())->latest()->get();
        $selectedId = $request->query('survey_id');
        $activeSurvey = $selectedId
            ? $surveys->firstWhere('id', $selectedId) ?? $surveys->first()
            : $surveys->first();

        return view('recommendation', compact('surveys', 'activeSurvey'));
    })->name('recommendations');

    // 3. Menu Riwayat Multi-Usaha
    Route::get('/businesses', function () {
        $surveys = Survey::where('user_id', Auth::id())->latest()->get();
        return view('businesses', compact('surveys'));
    })->name('businesses');

    // Kuesioner CRUD
    Route::get('/survey/create', [SurveyController::class, 'create'])->name('survey.create');
    Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');
    Route::get('/survey/{id}/edit', [SurveyController::class, 'edit'])->name('survey.edit');
    Route::put('/survey/{id}', [SurveyController::class, 'update'])->name('survey.update');
    Route::delete('/survey/{id}', [SurveyController::class, 'destroy'])->name('survey.destroy');

    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Logout (di luar middleware auth agar tidak error 419/405 saat session habis atau diakses langsung)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);