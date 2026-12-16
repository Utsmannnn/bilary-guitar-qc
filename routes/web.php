<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InspeksiController;
use App\Http\Controllers\BasisPengetahuanController;
use App\Http\Controllers\AdminUserController;

Route::get('/', fn() => redirect()->route('login'));

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Semua Role: Dashboard & Grafik
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Karyawan QC: Mengisi Survey Inspeksi
    Route::middleware('role:qc')->group(function () {
        Route::get('/inspeksi/baru', [InspeksiController::class, 'create'])->name('inspeksi.create');
        Route::post('/inspeksi', [InspeksiController::class, 'store'])->name('inspeksi.store');
    });

    // Semua Role: Melihat Riwayat & Hasil Akhir (Read-Only, QC dibatasi miliknya sendiri)
    Route::get('/inspeksi', [InspeksiController::class, 'index'])->name('inspeksi.index');
    Route::get('/inspeksi/{id}', [InspeksiController::class, 'show'])->name('inspeksi.show');

    // Pakar & Admin: Melihat Daftar Instrumen Survey & Basis Pengetahuan
    Route::middleware('role:pakar,admin')->group(function () {
        Route::get('/basis-pengetahuan', [BasisPengetahuanController::class, 'index'])->name('pakar.index');
    });

    // Khusus Pakar: CRUD Penuh Instrumen Survey (Gejala), Kerusakan/SOP, & Aturan CF
    Route::middleware('role:pakar')->group(function () {
        Route::post('/basis-pengetahuan/gejala', [BasisPengetahuanController::class, 'storeGejala'])->name('pakar.gejala.store');
        Route::put('/basis-pengetahuan/gejala/{kode}', [BasisPengetahuanController::class, 'updateGejala'])->name('pakar.gejala.update');
        Route::delete('/basis-pengetahuan/gejala/{kode}', [BasisPengetahuanController::class, 'destroyGejala'])->name('pakar.gejala.destroy');

        Route::post('/basis-pengetahuan/kerusakan', [BasisPengetahuanController::class, 'storeKerusakan'])->name('pakar.kerusakan.store');
        Route::put('/basis-pengetahuan/kerusakan/{kode}', [BasisPengetahuanController::class, 'updateKerusakan'])->name('pakar.kerusakan.update');
        Route::delete('/basis-pengetahuan/kerusakan/{kode}', [BasisPengetahuanController::class, 'destroyKerusakan'])->name('pakar.kerusakan.destroy');

        Route::post('/basis-pengetahuan/aturan', [BasisPengetahuanController::class, 'storeAturan'])->name('pakar.aturan.store');
        Route::put('/basis-pengetahuan/aturan/{id}', [BasisPengetahuanController::class, 'updateAturan'])->name('pakar.aturan.update');
        Route::delete('/basis-pengetahuan/aturan/{id}', [BasisPengetahuanController::class, 'destroyAturan'])->name('pakar.aturan.destroy');
    });

    // Khusus Admin: Manajemen Akun Pengguna
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
});