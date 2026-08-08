<?php

use App\Http\Controllers\AppBankController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AppInvestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketingController;
use Illuminate\Support\Facades\Route;

// ─── Public marketing site ───────────────────────────────────
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/recursos', [MarketingController::class, 'features'])->name('features');
Route::get('/precos', [MarketingController::class, 'pricing'])->name('pricing');
Route::get('/sobre', [MarketingController::class, 'about'])->name('about');
Route::get('/contato', [MarketingController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (banking — auth-gated, mock) ────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/contas', [AppBankController::class, 'accounts'])->name('app.accounts');
    Route::get('/app/cartoes', [AppBankController::class, 'cards'])->name('app.cards');
    Route::get('/app/transacoes', [AppBankController::class, 'transactions'])->name('app.transactions');
    Route::get('/app/transferir', [AppBankController::class, 'transfer'])->name('app.transfer');
    Route::get('/app/investimentos', [AppInvestController::class, 'index'])->name('app.invest');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
