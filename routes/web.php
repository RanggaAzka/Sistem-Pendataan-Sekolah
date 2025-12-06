<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasDetailController;
use App\Http\Controllers\UserController;

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // MASTER DATA
    Route::resource('tahun-ajar', TahunAjarController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class);

    Route::post('/siswa/{id}/riwayat/store', [SiswaController::class, 'storeRiwayat'])
    ->name('siswa.storeRiwayat');

    // SISWA + HISTORY KELAS
    Route::resource('siswa', SiswaController::class);
    
    // USER MANAGEMENT
    Route::middleware('is_admin')->group(function () {
        Route::resource('/users', UserController::class);
    });

});

require __DIR__.'/auth.php';
