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

// Route Undangan Kuesioner Responden (Bisa diakses orang yang diundang tanpa login akun analis)
Route::get('/invite/{token}', [SurveyController::class, 'showInvite'])->name('survey.invite');
Route::post('/invite/{token}', [SurveyController::class, 'storeInvite'])->name('survey.invite.store');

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
    // 1. Menu Ringkasan Eksekutif (Dashboard - Akumulasi Multi-Responden per Usaha)
    Route::get('/dashboard', function (Request $request) {
        $rawSurveys = Survey::where('user_id', Auth::id())->latest()->get();
        $businesses = SurveyController::buildAggregatedBusinesses($rawSurveys);
        $selectedId = $request->query('survey_id');

        $activeSurvey = $selectedId
            ? $businesses->firstWhere('id', (int) $selectedId) ?? $businesses->first()
            : $businesses->first();

        return view('dashboard', compact('businesses', 'activeSurvey'));
    })->name('dashboard');

    // Kirim Laporan Hasil Analisis ke Email Owner Terdaftar
    Route::post('/dashboard/send-report-email', [SurveyController::class, 'sendReportToOwnerEmail'])
        ->name('dashboard.sendReportEmail');

    // 2. Menu Titik Kritis & Rekomendasi Aksi
    Route::get('/recommendations', function (Request $request) {
        $rawSurveys = Survey::where('user_id', Auth::id())->latest()->get();
        $businesses = SurveyController::buildAggregatedBusinesses($rawSurveys);
        $selectedId = $request->query('survey_id');

        $activeSurvey = $selectedId
            ? $businesses->firstWhere('id', (int) $selectedId) ?? $businesses->first()
            : $businesses->first();

        return view('recommendation', compact('businesses', 'activeSurvey'));
    })->name('recommendations');

    // Generate Saran AI Gemini untuk Owner dari Hasil Kuesioner
    Route::post('/recommendations/ai-advice', [SurveyController::class, 'generateAiAdvice'])
        ->name('recommendations.aiAdvice');

    // 3. Menu Riwayat Multi-Usaha
    Route::get('/businesses', function () {
        $rawSurveys = Survey::where('user_id', Auth::id())->latest()->get();
        $businesses = SurveyController::buildAggregatedBusinesses($rawSurveys);

        return view('businesses', compact('businesses'));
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

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);