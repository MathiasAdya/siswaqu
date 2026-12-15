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

    // ---- Paket A: kelola akun user + reset password ----
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::put('/users/{user}/password', [Admin\UserController::class, 'resetPassword'])->name('users.password');
    });

    // ---- Paket C: dashboard, nilai, laporan ----
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [Admin\LaporanController::class, 'pdf'])->name('laporan.pdf');
    });

    // ---- Paket B: data master (admin) ----
    // parameters() dipakai karena Laravel salah menebak bentuk tunggal kata Indonesia ("kelas" -> "kela").
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('kelas', Admin\KelasController::class)->except('show')->parameters(['kelas' => 'kelas']);
        Route::resource('mapel', Admin\MataPelajaranController::class)->except('show')->parameters(['mapel' => 'mapel']);
        Route::resource('guru', Admin\GuruController::class)->except('show')->parameters(['guru' => 'guru']);
        Route::resource('siswa', Admin\SiswaController::class)->except('show')->parameters(['siswa' => 'siswa']);
        Route::resource('pengajaran', Admin\PengajaranController::class)->except('show')->parameters(['pengajaran' => 'pengajaran']);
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
