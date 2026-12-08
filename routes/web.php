<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruJurnalController;
use App\Http\Controllers\KajurController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\KurikulumController;

// ================= AUTENTIKASI =================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

// ================= GURU MAPEL =================
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruJurnalController::class, 'dashboard'])->name('dashboard');
    Route::get('/jurnal', [GuruJurnalController::class, 'riwayat'])->name('jurnal.index');
    Route::get('/jurnal/{jadwal}/isi', [GuruJurnalController::class, 'create'])->name('jurnal.create');
    Route::post('/jurnal/{jadwal}/isi', [GuruJurnalController::class, 'store'])->name('jurnal.store');
    Route::get('/riwayat', [GuruJurnalController::class, 'riwayat'])->name('riwayat');
});

// ================= K3 / KAJUR (9 JURUSAN) =================
Route::middleware(['auth', 'role:k3'])->prefix('k3')->name('k3.')->group(function () {
    Route::get('/dashboard', [KajurController::class, 'dashboard'])->name('dashboard');
    Route::get('/guru', [KajurController::class, 'guru'])->name('guru');
    Route::get('/walas', [KajurController::class, 'walas'])->name('walas');
    Route::get('/siswa', [KajurController::class, 'siswa'])->name('siswa');
    Route::get('/jurnal', [KajurController::class, 'jurnal'])->name('jurnal');
    Route::post('/jurnal/{jurnal}/validasi', [KajurController::class, 'validasi'])->name('validasi');
});

// ================= WALI KELAS =================
Route::middleware(['auth', 'role:walikelas'])->prefix('walikelas')->name('walikelas.')->group(function () {
    Route::get('/dashboard', [WaliKelasController::class, 'dashboard'])->name('dashboard');
    Route::get('/presensi', [WaliKelasController::class, 'presensi'])->name('presensi');
    Route::get('/jurnal', [WaliKelasController::class, 'jurnal'])->name('jurnal');
});

// ================= KURIKULUM =================
Route::middleware(['auth', 'role:kurikulum'])->prefix('kurikulum')->name('kurikulum.')->group(function () {
    Route::get('/dashboard', [KurikulumController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal', [KurikulumController::class, 'jadwalIndex'])->name('jadwal.index');
    Route::get('/laporan', [KurikulumController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/cetak', [KurikulumController::class, 'cetak'])->name('laporan.cetak');
});
