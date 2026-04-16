<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AreaParkirController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\GerbangController;

// Route Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Route untuk Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Route untuk Tiket Parkir (Struk Digital)
Route::get('/tiket/{token}', [TransaksiController::class, 'publikTiket'])->name('publik.tiket');

// ============================
// KIOSK - Akses oleh Akun Gate
// ============================
Route::middleware(['auth', 'role:gate'])->prefix('kiosk')->name('kiosk.')->group(function () {
    Route::get('masuk', [KioskController::class, 'masuk'])->name('masuk');
    Route::post('masuk', [KioskController::class, 'prosesMasuk'])->name('masuk.proses');
    Route::get('masuk/tiket/{id}', [KioskController::class, 'tiketMasuk'])->name('masuk.tiket');
    
    Route::get('keluar', [KioskController::class, 'keluar'])->name('keluar');
    Route::post('api/cari', [KioskController::class, 'cariTiket'])->name('api.cari');
    Route::post('keluar/{id}', [KioskController::class, 'prosesKeluar'])->name('keluar.proses');
    
    Route::post('darurat', [KioskController::class, 'darurat'])->name('darurat');
});

// Route Dashboard (semua role kecuali gate)
Route::middleware(['auth', 'role:admin,petugas,pemilik'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ============================
// ADMINISTRATOR
// ============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('area', AreaParkirController::class)->except(['create', 'show', 'edit']);
    Route::resource('user', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('tarif', TarifController::class)->except(['create', 'show', 'edit']);
    Route::resource('kendaraan', KendaraanController::class)->except(['create', 'show', 'edit']);
    Route::resource('gerbang', GerbangController::class)->except(['create', 'show', 'edit']);
    Route::get('log', [LogAktivitasController::class, 'index'])->name('log.index');
});

// ============================
// PETUGAS OPERASIONAL
// ============================
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    // Gate Control & Lockdown
    Route::get('kontrol', [TransaksiController::class, 'gateControl'])->name('kontrol');
    Route::post('gate/{id}/toggle', [TransaksiController::class, 'toggleGate'])->name('gate.toggle');
    Route::post('darurat/{id}/handle', [TransaksiController::class, 'handleDarurat'])->name('darurat.handle');
    Route::get('api/darurat', [TransaksiController::class, 'getDaruratNotif'])->name('api.darurat');
    Route::get('api/gate-status', [TransaksiController::class, 'getGateStatus'])->name('api.gate.status');
    
    Route::post('lockdown/aktifkan', [TransaksiController::class, 'aktivasiLockdown'])->name('lockdown.aktifkan');
    Route::post('lockdown/{id}/nonaktifkan', [TransaksiController::class, 'nonaktifkanLockdown'])->name('lockdown.nonaktifkan');

    // SOP Kehilangan Tiket
    Route::get('kehilangan', [TransaksiController::class, 'kehilanganTiket'])->name('kehilangan');
    Route::post('api/cari-plat', [TransaksiController::class, 'cariByPlat'])->name('api.cari.plat');
    Route::post('kehilangan/{id}', [TransaksiController::class, 'prosesKehilangan'])->name('kehilangan.proses');
    
    // Legacy support for Struk
    Route::get('struk/{id}', [TransaksiController::class, 'struk'])->name('struk');
});

// ============================
// PEMILIK
// ============================
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
});