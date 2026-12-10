<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('page.landing-page');
});

Route::get('/dashboard', function () {
    return view('page.dashboard-page');
});

// Laporan
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

// Transaksi
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

Route::get('/about', function () {
    return view('Aboutus-page');
});

Route::redirect('/aboutus', '/about');
