<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\JenisMobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {

    // Dashboard admin
    Route::get('/admin', [AdminDashboardController::class,'index'])->name('admin.dashboard');

    // CRUD mobil
    Route::resource('mobil', JenisMobilController::class);

    // CRUD pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // Laporan transaksi (hanya admin)
    Route::get('/laporan', [LaporanController::class,'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class,'cetak'])->name('laporan.cetak'); // opsional cetak PDF
});

/*
|--------------------------------------------------------------------------
| PETUGAS ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','petugas'])->group(function () {

    // Dashboard petugas
    Route::get('/petugas', [PetugasDashboardController::class,'index'])->name('petugas.dashboard');

    // CRUD transaksi
    Route::resource('transaksi', TransaksiController::class);

    // Tombol selesai transaksi
    Route::post('/transaksi/{id}/selesai', [TransaksiController::class,'selesai'])->name('transaksi.selesai');
});