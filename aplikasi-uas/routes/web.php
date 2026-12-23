<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ManajerController;
use App\Http\Controllers\PelangganController; // <-- Ditambahkan

//landing page
Route::get('/', function () {
    return view('front.dashboard');
});

//tanpa login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// manajer
Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () {
Route::get('/dashboard', [ManajerController::class, 'dashboard'])->name('dashboard');
Route::get('/laporan/ekspor', [ManajerController::class, 'eksporLaporan'])->name('laporan.ekspor');

Route::get('/pengguna', [ManajerController::class, 'penggunaIndex'])->name('pengguna.index');
Route::post('/pengguna', [ManajerController::class, 'penggunaStore'])->name('pengguna.store');
Route::put('/pengguna/{id}', [ManajerController::class, 'penggunaUpdate'])->name('pengguna.update');
Route::delete('/pengguna/{id}', [ManajerController::class, 'penggunaDestroy'])->name('pengguna.destroy');

Route::get('/barang', [ManajerController::class, 'barangIndex'])->name('barang.index');
Route::post('/barang', [ManajerController::class, 'barangStore'])->name('barang.store');
Route::put('/barang/{id}', [ManajerController::class, 'barangUpdate'])->name('barang.update');
Route::delete('/barang/{id}', [ManajerController::class, 'barangDestroy'])->name('barang.destroy');

Route::get('/riwayat', [ManajerController::class, 'riwayatTransaksi'])->name('riwayat');
Route::get('/transaksi/{id}', [ManajerController::class, 'detailTransaksi'])->name('detail');
});

//kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
Route::get('/transaksi', [KasirController::class, 'index'])->name('index');
Route::post('/transaksi', [KasirController::class, 'storeTransaksi'])->name('store');
Route::patch('/transaksi/{id}/status', [KasirController::class, 'updateStatus'])->name('status');
Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('riwayat');
Route::get('/transaksi/{id}', [KasirController::class, 'detail'])->name('detail');
Route::get('/struk/{id}', [KasirController::class, 'cetakStruk'])->name('struk');
});

//pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
Route::get('/menu', [PelangganController::class, 'index'])->name('menu');
Route::post('/pesan', [PelangganController::class, 'storePesanan'])->name('pesan');
Route::get('/riwayat', [PelangganController::class, 'riwayat'])->name('riwayat');
Route::get('/transaksi/{id}', [PelangganController::class, 'detail'])->name('detail');
Route::get('/katalog', [PelangganController::class, 'index'])->name('katalog.index');
});