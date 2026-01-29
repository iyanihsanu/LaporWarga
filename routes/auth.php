<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');

    Route::get('/laporan/{jenis}', [LaporanController::class, 'create'])->name('laporan.create'); // jenis: kebakaran|medis|pencurian
    Route::post('/laporan/{jenis}', [LaporanController::class, 'store'])->name('laporan.store');

    Route::get('/riwayat', [LaporanController::class, 'index'])->name('laporan.index');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
});
