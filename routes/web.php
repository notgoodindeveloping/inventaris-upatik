<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RiwayatPerawatanController;
use App\Http\Controllers\SupplierController;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

// Rute Halaman Utama (Otomatis ke Dashboard jika sudah login, atau ke Login jika belum)
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

// Rute Publik QR Code (Dapat diakses tanpa login maupun saat login sebagai Admin/Superadmin)
Route::get('/scan-qr', [BarangController::class, 'scan'])->name('barang.scan');
Route::get('/cek-barang/{kode}', [BarangController::class, 'cekBarang'])->name('barang.publik');

// Rute Tamu (Hanya untuk pengguna yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute Terautentikasi (Superadmin & Admin)
Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalBarang' => Barang::count(),
            'barangTersedia' => Barang::where('status', 'Tersedia')->count(),
            'barangDiperbaiki' => Barang::where('status', 'Diperbaiki')->count(),
            'totalKategori' => Kategori::count(),
        ]);
    })->name('dashboard');

    // Modul Inventaris Barang & Cetak Label QR
    Route::get('/barang/{barang}/cetak-qr', [BarangController::class, 'cetakQr'])->name('barang.cetak-qr');
    Route::resource('barang', BarangController::class);

    // Modul Riwayat Perawatan & Data Master
    Route::resource('riwayat-perawatan', RiwayatPerawatanController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('kategori', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('supplier', SupplierController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

// Rute Khusus Superadmin (Manajemen Akun Admin)
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', AdminController::class)
            ->only(['index', 'store', 'update', 'destroy']);
    });