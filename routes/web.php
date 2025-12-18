<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController; // Kita buat nanti
use App\Livewire\MonitorAntrian;

// 1. LANDING PAGE (Halaman Utama)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. BAGIAN PASIEN (Pendaftaran)
Route::get('/daftar', [AntrianController::class, 'index'])->name('antrian.index');
Route::post('/daftar', [AntrianController::class, 'store'])->name('antrian.store');

// 3. MONITOR TV (Tanpa Login)
Route::get('/monitor', MonitorAntrian::class)->name('monitor');

// 4. BAGIAN ADMIN (Login & Dashboard)
// Halaman Login
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman Dashboard (Hanya bisa diakses kalau sudah login)
// Kita pakai middleware 'auth' nanti, sementara kita buka dulu biar gampang
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/panggil/{id}', [AdminController::class, 'panggil'])->name('admin.panggil');
Route::post('/admin/selesai/{id}', [AdminController::class, 'selesai'])->name('admin.selesai');