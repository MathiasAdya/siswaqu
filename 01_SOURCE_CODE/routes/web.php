<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Guru;
use App\Http\Controllers\Siswa;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route(auth()->user()->dashboardRoute()));
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/profil/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/profil/password', [PasswordController::class, 'update'])->name('password.update');

    // ---- Paket C: dashboard, nilai, laporan ----
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [Admin\LaporanController::class, 'pdf'])->name('laporan.pdf');
    });

    Route::prefix('guru')->name('guru.')->middleware('role:guru')->group(function () {
        Route::get('/dashboard', Guru\DashboardController::class)->name('dashboard');
        Route::get('/nilai', [Guru\NilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/{pengajaran}', [Guru\NilaiController::class, 'edit'])->name('nilai.edit');
        Route::put('/nilai/{pengajaran}', [Guru\NilaiController::class, 'update'])->name('nilai.update');
        Route::get('/laporan', [Guru\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{pengajaran}/pdf', [Guru\LaporanController::class, 'pdf'])->name('laporan.pdf');
    });

    Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
        Route::get('/dashboard', Siswa\DashboardController::class)->name('dashboard');
        Route::get('/nilai', [Siswa\NilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/rapor', [Siswa\NilaiController::class, 'rapor'])->name('nilai.rapor');
    });
});
