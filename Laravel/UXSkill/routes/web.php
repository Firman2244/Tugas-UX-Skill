<?php

use App\Http\Controllers\TopupController;
use App\Http\Controllers\UjiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::get('/transaksi', [TopupController::class, 'riwayat'])->name('topup.riwayat');

// Uji kebergunaan tanpa moderator
Route::get('/uji', [UjiController::class, 'index'])->name('uji.index');
Route::post('/uji', [UjiController::class, 'store'])->name('uji.store');
Route::get('/uji/hasil', [UjiController::class, 'hasil'])->name('uji.hasil');
Route::get('/uji/hasil.csv', [UjiController::class, 'csv'])->name('uji.csv');
Route::get('/uji/rekap', [UjiController::class, 'rekap'])->name('uji.rekap');
