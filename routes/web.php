<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiaristaController;

Route::get('/', function () {
    return redirect()->route('diaristas.index');
});

Route::resource('diaristas', DiaristaController::class);