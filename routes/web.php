<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['show', 'destroy'])->parameters(['kategori' => 'kategori']);
    Route::resource('buku', BukuController::class)->except(['show', 'destroy'])->parameters(['buku' => 'buku']);
    Route::resource('anggota', AnggotaController::class)->except(['show', 'destroy'])->parameters(['anggota' => 'anggota']);
    Route::resource('peminjaman', PeminjamanController::class)->except(['show', 'destroy'])->parameters(['peminjaman' => 'peminjaman']);

    // Hapus data: hanya admin (Gate "hapus-data")
    Route::middleware('can:hapus-data')->group(function () {
        Route::delete('kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
        Route::delete('buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
        Route::delete('anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');
        Route::delete('peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });
});
