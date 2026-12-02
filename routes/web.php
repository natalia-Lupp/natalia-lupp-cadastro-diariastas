<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiaristaController;
use Illuminate\Support\Facades\Cache;

Route::get('/', function () {
    return redirect()->route('diaristas.index');
});

Route::resource('diaristas', DiaristaController::class);

Route::post('/fake-logout', function () {
    // Limpa os dados da sessão atual
    session()->invalidate();

    // Renova o token CSRF
    session()->regenerateToken();

    // Limpa o cache da aplicação
    Cache::flush();

    return redirect()
        ->route('diaristas.index')
        ->with('success', 'Sessão e cache limpos com sucesso!');
})->name('fake.logout');