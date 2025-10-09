<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\ApiDistributionController;

Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');

// Rute utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rute untuk login
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');

// Rute untuk registrasi
Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [UserController::class, 'register'])->name('register');

// Rute untuk halaman login admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');

// Rute untuk menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/dashboard', [MenuController::class, 'dashboard'])->name('menu.dashboard');

// Rute untuk melanjutkan ke halaman pembayaran
Route::post('/menu/pembayaran', [MenuController::class, 'goToPembayaran'])->name('menu.pembayaran');

// Rute untuk reservasi
Route::get('/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');

// Rute untuk dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// Rute untuk logout
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/menu/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.menu');
Route::post('/pembayaran/proses', [PembayaranController::class, 'process'])->name('pembayaran.process');
// Rute untuk pembayaran (menggunakan grup 'pembayaran')
Route::prefix('pembayaran')->group(function () {
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index'); // Menampilkan halaman pembayaran
    Route::post('/pembayaran', [PembayaranController::class, 'process'])->name('proses-pembayaran'); // Memproses pembayaran
    Route::post('/store', [PembayaranController::class, 'store'])->name('pembayaran.store'); // Menyimpan data pembayaran
    Route::get('/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show'); // Menampilkan detail pembayaran
    Route::get('/{id}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit'); // Form untuk edit pembayaran
    Route::put('/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update'); // Memperbarui pembayaran
    Route::delete('/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy'); // Menghapus pembayaran
});

use App\Http\Controllers\PaymentController;

// Rute untuk menampilkan daftar pembayaran
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

// Rute untuk menampilkan form tambah pembayaran
Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');

// Rute untuk menyimpan data pembayaran baru
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

// Rute untuk menampilkan detail pembayaran
Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');

// Rute untuk menampilkan form edit pembayaran
Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');

// Rute untuk memperbarui data pembayaran
Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');

// Rute untuk menghapus pembayaran
Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');


// Route resource untuk tables
Route::resource('/tables', TableController::class);

// Route resource untuk products - DIPINDAHKAN KE routes/api.php
// Untuk web-based product management, bisa dibuat controller terpisah jika diperlukan
// Route::resource('/products', ProductController::class);

// Rute untuk menampilkan daftar pengguna
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// Rute untuk menampilkan daftar reservasi
Route::get('/dashboard/reservasi', [ReservasiController::class, 'index'])->name('dashboard.reservasi');
Route::post('/dashboard/reservasi', [ReservasiController::class, 'store'])->name('dashboard.reservasi.store');

// Group rute untuk pesanan
Route::prefix('pesanan')->group(function () {
    // Tampilkan daftar pesanan
    Route::get('/', [PesananController::class, 'index'])->name('pesanan.index');
    
    // Tampilkan detail pesanan
    Route::get('/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    
    // Form untuk edit pesanan
    Route::get('/{id}/edit', [PesananController::class, 'edit'])->name('pesanan.edit');
    
    // Update data pesanan
    Route::put('/{id}', [PesananController::class, 'update'])->name('pesanan.update');
    
    // Hapus pesanan
    Route::delete('/{id}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
});

// Rute untuk halaman pembayaran
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

// Rute untuk memproses pembayaran
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

// API Distribution Dashboard Routes
Route::prefix('api-distribution')->name('api.')->group(function () {
    Route::get('/', [ApiDistributionController::class, 'index'])->name('index');
    Route::get('/{kelompok}', [ApiDistributionController::class, 'show'])->name('show')->where('kelompok', '[1-9]|10');
    Route::get('/{kelompok}/product/{productId}', [ApiDistributionController::class, 'detail'])->name('detail')->where('kelompok', '[1-9]|10');
    Route::post('/{kelompok}/refresh', [ApiDistributionController::class, 'refresh'])->name('refresh')->where('kelompok', '[1-9]|10');

    // CRUD Routes
    Route::get('/{kelompok}/categories', [ApiDistributionController::class, 'getCategories'])->name('categories')->where('kelompok', '[1-9]|10');
    Route::post('/{kelompok}/product', [ApiDistributionController::class, 'store'])->name('product.store')->where('kelompok', '[1-9]|10');
    Route::put('/{kelompok}/product/{productId}', [ApiDistributionController::class, 'update'])->name('product.update')->where('kelompok', '[1-9]|10');
    Route::delete('/{kelompok}/product/{productId}', [ApiDistributionController::class, 'destroy'])->name('product.destroy')->where('kelompok', '[1-9]|10');
});
