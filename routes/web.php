<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/pencatatan', [InventoryController::class, 'index'])->name('pencatatan.index');
    Route::post('/pencatatan/barang', [InventoryController::class, 'store'])->name('pencatatan.store');
    Route::post('/pencatatan/barang/{item}/mutasi', [InventoryController::class, 'movement'])->name('pencatatan.movement');

    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
    Route::get('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'show'])->name('barang-masuk.show');
    Route::patch('/barang-masuk/{barangMasuk}/status', [BarangMasukController::class, 'updateStatus'])->name('barang-masuk.status');

    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
    Route::get('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'show'])->name('barang-keluar.show');
    Route::patch('/barang-keluar/{barangKeluar}/status', [BarangKeluarController::class, 'updateStatus'])->name('barang-keluar.status');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('laporan.csv');

    Route::redirect('/komunikasi', '/notifikasi');
    Route::get('/notifikasi', [CommunicationController::class, 'index'])->name('komunikasi.index');
    Route::post('/notifikasi', [CommunicationController::class, 'store'])->name('komunikasi.store');
    Route::patch('/notifikasi/{communication}/read', [CommunicationController::class, 'markRead'])->name('komunikasi.read');
});
