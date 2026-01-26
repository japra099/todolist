<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AspirasiFeedbackController;

// Halaman utama redirect ke form aspirasi
Route::get('/', function () {
    return redirect()->route('aspirasi.form');
});

// Route untuk Siswa
Route::prefix('siswa')->group(function () {
    Route::get('/form-aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.form');
    Route::post('/form-aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
    Route::get('/daftar-aspirasi', [AspirasiController::class, 'show'])->name('aspirasi.daftar');
    Route::delete('/aspirasi/{id}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy');
});

// Route untuk Admin
Route::prefix('admin')->group(function () {
    Route::get('/feedback', [AspirasiFeedbackController::class, 'index'])->name('feedback.index');
    Route::put('/feedback/{id}', [AspirasiFeedbackController::class, 'update'])->name('feedback.update');
});