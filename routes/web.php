<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard (semua role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lahan - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('lahan', LahanController::class);
    });

    // Gudang - Admin manage, CEO & Admin view
    Route::middleware('role:admin')->group(function () {
        Route::get('/gudang/create', [GudangController::class, 'create'])->name('gudang.create');
        Route::post('/gudang', [GudangController::class, 'store'])->name('gudang.store');
        Route::get('/gudang/{gudang}/edit', [GudangController::class, 'edit'])->name('gudang.edit');
        Route::put('/gudang/{gudang}', [GudangController::class, 'update'])->name('gudang.update');
        Route::delete('/gudang/{gudang}', [GudangController::class, 'destroy'])->name('gudang.destroy');
    });
    Route::middleware('role:admin,ceo')->group(function () {
        Route::get('/gudang', [GudangController::class, 'index'])->name('gudang.index');
        Route::get('/gudang/{gudang}', [GudangController::class, 'show'])->name('gudang.show');
    });

    // Barang Masuk - Karyawan & Admin
    Route::middleware('role:karyawan,admin')->group(function () {
        Route::resource('barang-masuk', BarangMasukController::class)->parameters([
            'barang-masuk' => 'barangMasuk',
        ]);
    });

    // Barang Keluar - Admin & Karyawan
    Route::middleware('role:admin,karyawan')->group(function () {
        Route::resource('barang-keluar', BarangKeluarController::class)->parameters([
            'barang-keluar' => 'barangKeluar',
        ]);
    });

    // Pengiriman - Admin & Karyawan
    Route::middleware('role:admin,karyawan')->group(function () {
        Route::resource('pengiriman', PengirimanController::class);
        Route::patch('/pengiriman/{pengiriman}/status', [PengirimanController::class, 'updateStatus'])->name('pengiriman.status');
    });

    // Produksi - Karyawan only
    Route::middleware('role:karyawan')->group(function () {
        Route::resource('produksi', ProduksiController::class);
    });

    // Laporan - CEO only
    Route::middleware('role:ceo,admin')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

    // Dashboard export - CEO only
    Route::middleware('role:ceo')->group(function () {
        Route::get('/dashboard/export', [DashboardController::class, 'exportMonthlyData'])->name('dashboard.export');
    });

    // User Management - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
