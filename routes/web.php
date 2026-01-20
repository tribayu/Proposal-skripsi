<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataLogController;

// Tambahkan ->name('dashboard') di akhir rute "/"
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Tambahkan ->name('topic.exploration') di akhir rute ini
Route::get('/topic-exploration', function () {
    return view('topic-exploration');
})->name('topic.exploration');

// Siapkan rute untuk Sentiment Analysis (Halaman 3)
Route::get('/sentiment-analysis', function () {
    return view('sentiment-analysis');
})->name('sentiment.analysis');

Route::get('/data-logs', [DataLogController::class, 'index'])->name('data.logs');
