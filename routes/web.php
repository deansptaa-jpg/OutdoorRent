<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AlatController;
use App\Http\Controllers\PenyewaanController;

use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\PenyewaanController as AdminPenyewaanController;
use App\Http\Controllers\Admin\AuthController;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==========================================
// KATALOG UNTUK PELANGGAN
// ==========================================

Route::get('/katalog', [AlatController::class, 'index'])
    ->name('alat.index');

// ==========================================
// PEMESANAN UNTUK PELANGGAN
// ==========================================

Route::get('/penyewaan/{id}', [PenyewaanController::class, 'create'])
    ->name('penyewaan.create');

Route::post('/penyewaan', [PenyewaanController::class, 'store'])
    ->name('penyewaan.store');

// ==========================================
// LOGIN DAN LOGOUT ADMIN
// ==========================================

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.process');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// ==========================================
// HALAMAN ADMIN — WAJIB LOGIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        // Pengelolaan alat
        Route::resource('alat', AdminAlatController::class);

        // Daftar penyewaan
        Route::get('/penyewaan', [
            AdminPenyewaanController::class,
            'index'
        ])->name('penyewaan.index');

        // Menyetujui penyewaan
        Route::patch('/penyewaan/{id}/setujui', [
            AdminPenyewaanController::class,
            'setujui'
        ])->name('penyewaan.setujui');

        // Menolak penyewaan
        Route::patch('/penyewaan/{id}/tolak', [
            AdminPenyewaanController::class,
            'tolak'
        ])->name('penyewaan.tolak');

        // Foto KTP penyewa
        Route::get('/penyewaan/{id}/foto-ktp', [
            AdminPenyewaanController::class,
            'fotoKtp'
        ])->name('penyewaan.foto-ktp');
    });
