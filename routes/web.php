<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PengaduanController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ==========================================
    // HAK AKSES VIEW (Bisa diakses Admin & User)
    // ==========================================
    Route::get('/penerbit', [PenerbitController::class, 'index']);
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/kartu', [KartuController::class, 'index'])->name('kartu.index');
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

    // ==========================================
    // HAK AKSES KHUSUS ADMIN (Tambah, Edit, Hapus)
    // ==========================================
    Route::middleware('admin')->group(function () {
        // Modul Aldo (Penerbit)
        Route::get('/penerbit/tambah', [PenerbitController::class, 'create']);
        Route::post('/penerbit', [PenerbitController::class, 'store']);
        Route::get('/penerbit/{id}/edit', [PenerbitController::class, 'edit']);
        Route::put('/penerbit/{id}', [PenerbitController::class, 'update']);
        Route::delete('/penerbit/{id}', [PenerbitController::class, 'destroy']);

        // Modul Ayesha (Anggota & Kartu)
        Route::patch('/anggota/{id}/tipe', [AnggotaController::class, 'updateTipe'])->name('anggota.updateTipe');
        Route::resource('anggota', AnggotaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::post('/kartu/buat', [KartuController::class, 'buat'])->name('kartu.buat');
        Route::delete('/kartu/hapus', [KartuController::class, 'hapus'])->name('kartu.hapus');

        // Modul Nauval (Buku)
        Route::resource('buku', BukuController::class)->only(['store', 'edit', 'update', 'destroy']);

        // Modul Bagas (Pengaduan)
        Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });
}); Route::get('/api/penerbit', function () {
    return \App\Models\Penerbit::all();
});

Route::get('/api/buku', function () {
    return \App\Models\Buku::all();
});