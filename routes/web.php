<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiaristaController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Cache;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('diaristas', DiaristaController::class);

Route::post('/fake-logout', function () {
    session()->invalidate();
    session()->regenerateToken();
    Cache::flush();

    return redirect()
        ->route('dashboard')
        ->with('success', 'Sessão e cache limpos com sucesso!');
})->name('fake.logout');