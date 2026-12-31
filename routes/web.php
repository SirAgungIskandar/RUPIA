<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;

// Halaman Login
Route::get('/login', [LoginController::class, 'index'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

<<<<<<< HEAD
// Dashboard (hanya bisa diakses setelah login)
Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard'); #->middleware('auth');
Route::post('/dashboard/tabungan', [dashboardController::class, 'storeTabungan'])->name('dashboard.tabungan.store');
Route::patch('/dashboard/tabungan/{id}/setor', [dashboardController::class, 'setorTabungan'])->name('dashboard.tabungan.setor');
Route::delete('/dashboard/tabungan/{id}', [dashboardController::class, 'destroyTabungan'])->name('dashboard.tabungan.destroy');
=======
// Halaman Register
Route::get('/register', [RegisterController::class, 'index'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->middleware('guest')
    ->name('register.process');
>>>>>>> origin/fiturlogin

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [dashboardController::class, 'index']);

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->name('transaksi.store');

    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])
        ->name('transaksi.destroy');
});

// About
Route::get('/about', function () {
    return view('Aboutus-page');
});

Route::redirect('/aboutus', '/about');
