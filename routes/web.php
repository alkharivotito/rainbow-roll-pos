<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ReviewController;


// PUBLIK (Dapat dilihat tanpa login)
Route::get('/', [PelangganController::class, 'index'])->name('home');

// AUTH (Login, Register, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// PELANGGAN (Wajib Login saat beli & pantau pesanan)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::post('/keranjang/tambah/{id}', [PelangganController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    Route::get('/keranjang', [PelangganController::class, 'keranjang'])->name('keranjang.index');
    Route::post('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan/{id}/qris', [PelangganController::class, 'tampilQris'])->name('pesanan.qris');
    Route::post('/pesanan/{id}/konfirmasi-qris', [PelangganController::class, 'konfirmasiQris'])->name('pesanan.konfirmasi_qris');
    Route::get('/pesanan-saya', [PelangganController::class, 'pesananSaya'])->name('pesanan.saya');
    Route::get('/pesanan-saya/{id}', [PelangganController::class, 'detailPesanan'])->name('pesanan.detail');
    Route::get('/struk/{id}/cetak', [PelangganController::class, 'cetakStruk'])->name('struk.cetak');
    Route::post('/keranjang/tambah/{id}', [PelangganController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    Route::patch('/keranjang/update/{id}', [PelangganController::class, 'updateKeranjang'])->name('keranjang.update');
    Route::get('/keranjang', [PelangganController::class, 'keranjang'])->name('keranjang.index');
});

    // CETAK STRUK (Bisa diakses Pelanggan & Kasir)
    Route::get('/struk/{id}/cetak', [PelangganController::class, 'cetakStruk'])
    ->name('struk.cetak')
    ->middleware('auth');

    // KASIR
    Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pesanan', [KasirController::class, 'index'])->name('pesanan.index');
    Route::post('/checkout', [KasirController::class, 'checkout'])->name('checkout');
    Route::post('/pesanan/{id}/bayar-tunai', [KasirController::class, 'bayarTunai'])->name('pesanan.bayar');
    Route::patch('/pesanan/{id}/status', [KasirController::class, 'updateStatus'])->name('pesanan.status');
});

    Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');
    Route::post('/barang', [ManagerController::class, 'storeBarang'])->name('barang.store');
    Route::put('/barang/{id}', [ManagerController::class, 'updateBarang'])->name('barang.update');
    Route::delete('/barang/{id}', [ManagerController::class, 'destroyBarang'])->name('barang.destroy');
});

    // Pelanggan kirim ulasan
    Route::middleware(['auth', 'role:pelanggan'])->post('/review', [ReviewController::class, 'store'])->name('review.store');

    // Halaman khusus Manager melihat & menghapus review
    Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');
    Route::post('/barang', [ManagerController::class, 'storeBarang'])->name('barang.store');
    Route::put('/barang/{id}', [ManagerController::class, 'updateBarang'])->name('barang.update');
    Route::delete('/barang/{id}', [ManagerController::class, 'destroyBarang'])->name('barang.destroy');

    // Halaman Khusus Review Pelanggan
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});