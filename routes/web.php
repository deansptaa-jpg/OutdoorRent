<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AlatController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PembayaranController;

use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\PenyewaanController as AdminPenyewaanController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Admin\PengeluaranController;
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
// STATUS PESANAN UNTUK PELANGGAN
// ==========================================

Route::get('/status-pesanan/{token}', [
    PenyewaanController::class,
    'status'
])->name('penyewaan.status');


// ==========================================
// INFORMASI PENGAMBILAN PESANAN
// ==========================================

Route::get('/informasi-pengambilan/{token}', [
    PenyewaanController::class,
    'pengambilan'
])->name('penyewaan.pengambilan');


// ==========================================
// CEK STATUS PESANAN UNTUK PELANGGAN
// ==========================================

Route::get('/cek-status-pesanan', [
    PenyewaanController::class,
    'cekStatusForm'
])->name('penyewaan.cek-status');

Route::post('/cek-status-pesanan', [
    PenyewaanController::class,
    'cekStatusCari'
])->name('penyewaan.cek-status.cari');


// ==========================================
// PEMBAYARAN UNTUK PELANGGAN
// ==========================================

Route::get('/pembayaran/{token}', [
    PembayaranController::class,
    'show'
])->name('pembayaran.show');

Route::post('/pembayaran/{token}', [
    PembayaranController::class,
    'store'
])->name('pembayaran.store');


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

        // ======================================
        // PENGELOLAAN ALAT
        // ======================================

        Route::resource('alat', AdminAlatController::class);


        // ======================================
        // PENGELOLAAN PENYEWAAN
        // ======================================

        Route::get('/penyewaan', [
            AdminPenyewaanController::class,
            'index'
        ])->name('penyewaan.index');

        Route::patch('/penyewaan/{id}/setujui', [
            AdminPenyewaanController::class,
            'setujui'
        ])->name('penyewaan.setujui');

        Route::patch('/penyewaan/{id}/tolak', [
            AdminPenyewaanController::class,
            'tolak'
        ])->name('penyewaan.tolak');

        Route::get('/penyewaan/{id}/foto-ktp', [
            AdminPenyewaanController::class,
            'fotoKtp'
        ])->name('penyewaan.foto-ktp');


        // ======================================
        // VERIFIKASI PEMBAYARAN
        // ======================================

        Route::get('/pembayaran', [
            AdminPembayaranController::class,
            'index'
        ])->name('pembayaran.index');

        Route::patch('/pembayaran/{id}/setujui', [
            AdminPembayaranController::class,
            'setujui'
        ])->name('pembayaran.setujui');

        Route::patch('/pembayaran/{id}/tolak', [
            AdminPembayaranController::class,
            'tolak'
        ])->name('pembayaran.tolak');

        Route::get('/pembayaran/{id}/bukti', [
            AdminPembayaranController::class,
            'buktiPembayaran'
        ])->name('pembayaran.bukti');


        // ======================================
        // PENGELOLAAN PENGELUARAN
        // ======================================

        Route::resource('pengeluaran', PengeluaranController::class)
            ->only(['index', 'store', 'update', 'destroy']);


        // ======================================
        // LAPORAN KEUANGAN
        // ======================================

        Route::get('/laporan-keuangan', [
            LaporanKeuanganController::class,
            'index'
        ])->name('laporan-keuangan.index');

    });