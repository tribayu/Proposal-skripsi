<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataLogController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');


Route::get('/topic-exploration', function () {
    return view('topic-exploration');
})->name('topic.exploration');


Route::get('/sentiment-analysis', function () {
    return view('sentiment-analysis');
})->name('sentiment.analysis');

Route::get('/data-logs', [DataLogController::class, 'index'])->name('data.logs');
