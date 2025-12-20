<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController; // Kita buat nanti
use App\Livewire\MonitorAntrian;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\LaporanController;

// 1. LANDING PAGE (Halaman Utama)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Route Halaman Depan Kiosk (GET)
Route::get('/daftar', [AntrianController::class, 'index'])->name('antrian.index');

// Route Proses Daftar / Ambil Antrian (POST) - TAMBAHKAN INI
Route::post('/daftar', [AntrianController::class, 'store'])->name('antrian.daftar');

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
Route::post('/admin/lewati/{id}', [AdminController::class, 'lewati'])->name('admin.lewati');

// ROUTE DOKTER
Route::resource('admin/dokter', DokterController::class, ['as' => 'admin']);

// ROUTE POLI
Route::resource('admin/poli', PoliController::class, ['as' => 'admin'])->only(['index', 'update']);

// ROUTE LAPORAN
Route::get('admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
// ROUTE DATA REKAP
Route::get('admin/rekap', [RekapController::class, 'index'])->name('admin.laporan');