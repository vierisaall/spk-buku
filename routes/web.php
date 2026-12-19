<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpkController::class, 'index'])->name('home');
Route::post('/rekomendasi/hitung-saw', [SpkController::class, 'hitungSaw'])->name('spk.hitung');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/riwayat-rekomendasi', [SpkController::class, 'riwayat'])->name('spk.riwayat');

    Route::get('/admin', [AdminBookController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/buku', [AdminBookController::class, 'storeBuku'])->name('admin.buku.store');
    Route::put('/admin/buku/{buku}', [AdminBookController::class, 'updateBuku'])->name('admin.buku.update');
    Route::delete('/admin/buku/{buku}', [AdminBookController::class, 'destroyBuku'])->name('admin.buku.destroy');
    Route::put('/admin/kriteria/{kriteria}', [AdminBookController::class, 'updateKriteria'])->name('admin.kriteria.update');
});