<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiaristaController;
use Illuminate\Support\Facades\Route;

// Página inicial agora é a tela de login para convidados
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Dashboard agora exige estar logado
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout']) 
    ->middleware('auth')
    ->name('logout');

Route::resource('diaristas', DiaristaController::class)
    ->middleware(['auth', \App\Http\Middleware\EnsureCanManageDiaristas::class]);