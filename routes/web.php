<?php

use App\Http\Controllers\dashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;


// Login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Dashboard (hanya bisa diakses setelah login)
Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard'); #->middleware('auth');
Route::post('/dashboard/tabungan', [dashboardController::class, 'storeTabungan'])->name('dashboard.tabungan.store');
Route::patch('/dashboard/tabungan/{id}/setor', [dashboardController::class, 'setorTabungan'])->name('dashboard.tabungan.setor');
Route::delete('/dashboard/tabungan/{id}', [dashboardController::class, 'destroyTabungan'])->name('dashboard.tabungan.destroy');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// About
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
// Redirect About Us
Route::redirect('/aboutus', '/about');
