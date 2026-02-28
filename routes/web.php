<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoasController;
use App\Http\Controllers\Ai\AnalyzeController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

/**
 * Public Routes
 */
// Landing Page (Punto de entrada principal)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('welcome');

// Selector de idioma (Público para que funcione en la Landing)
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

/**
 * Protected Routes (Auth & Verified)
 */
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Principal (Vista consolidada)
    Route::get('/dashboard', [RoasController::class, 'dashboard'])->name('dashboard');

    // Resource: Analytics/ROAS
    Route::prefix('analytics')->group(function () {
        Route::get('/', [RoasController::class, 'index'])->name('roas.index');
        Route::post('/import', [RoasController::class, 'store'])->name('roas.store');
    });

    /**
     * AI Analysis Section (AdAnalytics Elite Tier)
     */
    Route::post('/ai/analyze', AnalyzeController::class)->name('api.ai.analyze');
    Route::get('/ai/history', [AnalyzeController::class, 'history']);
    Route::get('/ai/export/{id}', [AnalyzeController::class, 'exportPdf'])->name('ai.export');

    // User Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

});

require __DIR__ . '/auth.php';