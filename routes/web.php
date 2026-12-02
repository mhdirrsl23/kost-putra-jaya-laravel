<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::post('/booking', [PenyewaanController::class, 'store'])->name('booking.store');

// Auth (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/register', [PenghuniController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/penghuni', [PenyewaanController::class, 'index'])->name('penghuni.index');
    Route::post('/penyewaan/{penyewaan}/setujui', [PenyewaanController::class, 'approve'])->name('penyewaan.approve');
    Route::post('/penyewaan/{penyewaan}/aktifkan', [PenyewaanController::class, 'reactivate'])->name('penyewaan.reactivate');
    Route::delete('/penyewaan/{penyewaan}', [PenyewaanController::class, 'destroy'])->name('penyewaan.destroy');
    Route::get('/kamar', [KamarController::class, 'adminIndex'])->name('kamar.index');
    Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
    Route::put('/kamar/{kamar}', [KamarController::class, 'update'])->name('kamar.update');
    Route::delete('/kamar/{kamar}', [KamarController::class, 'destroy'])->name('kamar.destroy');
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::post('/tagihan/generate', [TagihanController::class, 'generate'])->name('tagihan.generate');
    Route::post('/tagihan/{tagihan}/setujui', [TagihanController::class, 'approve'])->name('tagihan.approve');
    Route::post('/tagihan/{tagihan}/tolak', [TagihanController::class, 'reject'])->name('tagihan.reject');
    Route::get('/keuangan', [TransaksiController::class, 'index'])->name('keuangan.index');
    Route::post('/transaksi/pengeluaran', [TransaksiController::class, 'storePengeluaran'])->name('transaksi.pengeluaran');
    Route::get('/keluhan', [KeluhanController::class, 'adminIndex'])->name('keluhan.index');
    Route::patch('/keluhan/{keluhan}', [KeluhanController::class, 'updateStatus'])->name('keluhan.update');
    Route::get('/pengumuman', [PengumumanController::class, 'adminIndex'])->name('pengumuman.index');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});

// Penghuni
Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    Route::get('/', [DashboardController::class, 'tenant'])->name('dashboard');
    Route::get('/tagihan', [TagihanController::class, 'tenantIndex'])->name('tagihan.index');
    Route::post('/tagihan/{tagihan}/bayar', [TagihanController::class, 'pay'])->name('tagihan.pay');
    Route::get('/keluhan', [KeluhanController::class, 'tenantIndex'])->name('keluhan.index');
    Route::post('/keluhan', [KeluhanController::class, 'store'])->name('keluhan.store');
});
