<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UkuranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\BarangUkuranController;

// Route Get
// Route::get('barang-ukuran', [BarangUkuranController::class, 'store'])->middleware('auth:sanctum');
Route::get('barang', [BarangController::class, 'index'])->middleware(['auth:sanctum', 'can:kasir']);
Route::get('ukuran', [UkuranController::class, 'index'])->middleware(['auth:sanctum']);
Route::get('barang-ukuran', [BarangUkuranController::class, 'index'])->middleware(['auth:sanctum', 'can:kasir']);
Route::get('pesanan', [PesananController::class, 'index'])->middleware(['auth:sanctum']);
Route::get('bahan', [BahanController::class, 'index'])->middleware(['auth:sanctum', 'can:admin']);
Route::get('barang/{id}/ukuran', [BarangUkuranController::class, 'getByBarangId'])->middleware(['auth:sanctum', 'can:kasir']);
Route::get('pemasukan', [PemasukanController::class, 'index'])->middleware(['auth:sanctum', 'can:admin']);
Route::get('pengeluaran', [PengeluaranController::class, 'index'])->middleware(['auth:sanctum', 'can:admin']);
Route::get('/barang-ukuran/{id}', [BarangUkuranController::class, 'show'])->middleware(['auth:sanctum', 'can:kasir']);
Route::get('/ukuran/{id}', [UkuranController::class, 'edit'])->middleware(['auth:sanctum', 'can:kasir']);

// Route Update
Route::put('barang/{id}', [BarangController::class, 'update'])->middleware(['auth:sanctum', 'can:kasir']);
Route::put('barang-ukuran/{id}', [BarangUkuranController::class, 'update'])->middleware(['auth:sanctum', 'can:kasir']);
Route::put('ukuran/{id}', [UkuranController::class, 'update'])->middleware(['auth:sanctum', 'can:kasir']);
Route::put('bahan/{id}', [BahanController::class, 'update'])->middleware(['auth:sanctum', 'can:admin']);

// Route Delete
Route::delete('barang/{id}', [BarangController::class, 'destroy'])->middleware(['auth:sanctum', 'can:kasir']);
Route::delete('barang-ukuran/{id}', [BarangUkuranController::class, 'destroy'])->middleware(['auth:sanctum', 'can:kasir']);
Route::delete('ukuran/{id}', [UkuranController::class, 'destroy'])->middleware(['auth:sanctum', 'can:kasir']);
Route::delete('pesanan/{id}', [PesananController::class, 'destroy'])->middleware(['auth:sanctum', 'can:admin']);
Route::delete('bahan/{id}', [BahanController::class, 'destroy'])->middleware(['auth:sanctum', 'can:admin']);
Route::delete('pemasukan/{id}', [PemasukanController::class, 'destroy'])->middleware(['auth:sanctum', 'can:admin']);

// route post
Route::post('barang-ukuran', [BarangUkuranController::class, 'store'])->middleware(['auth:sanctum', 'can:kasir']);
// Route::post('barang-ukuran', [BarangUkuranController::class, 'store']);
Route::post('pesanan', [PesananController::class, 'store'])->middleware(['auth:sanctum', 'can:kasir']);
Route::patch('pesanan/{id}/shipping-status', [PesananController::class, 'updateShippingStatus'])->middleware(['auth:sanctum', 'can:admin']);
Route::post('bahan/{id}', [BahanController::class, 'store'])->middleware(['auth:sanctum', 'can:admin']);
Route::post('ukuran', [UkuranController::class, 'store'])->middleware(['auth:sanctum', 'can:kasir']);

// route auth
Route::prefix('auth')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [LoginController::class, 'getUser'])->middleware('auth:sanctum');
});

// route midtrans
Route::prefix('midtrans')->group(function () {
    Route::post('/transaction', [\App\Http\Controllers\MidtransController::class, 'createTransaction'])->middleware(['auth:sanctum', 'can:kasir']);
    Route::post('/webhook', [\App\Http\Controllers\MidtransController::class, 'webhook']);
});
