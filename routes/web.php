<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;

// ========== LOGIN ==========
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/pilih-bagian', [AuthController::class, 'showBagian'])->name('bagian.show')->middleware('auth');
Route::post('/pilih-bagian', [AuthController::class, 'pilihBagian'])->name('bagian.post')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== HALAMAN UTAMA ==========
Route::middleware('auth')->group(function () {
    // Beranda (dashboard)
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');

    // Resource Arsip
    Route::resource('arsips', BerandaController::class);

    // Upload SPJ
    Route::get('/upload-spj', function () {
        return view('uploadspj');
    })->name('upload.spj');

    // Riwayat Upload
    Route::get('/riwayat-upload', function () {
        return view('riwayatupload');
    })->name('riwayat.upload');

    // Profil
    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');
});
