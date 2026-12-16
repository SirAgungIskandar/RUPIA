<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// Halaman Landing Page
Route::get('/', function () {
    return view('page.landing-page');
});

// Login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Dashboard (hanya bisa diakses setelah login)
Route::get('/dashboard', function () {
    return view('page.dashboard-page');
})->middleware('auth');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// About
Route::get('/about', function () {
    return view('Aboutus-page');
});

<<<<<<< HEAD
Route::redirect('/aboutus', '/about');
=======
// Redirect About Us
Route::redirect('/aboutus', '/about');
>>>>>>> origin/fiturlogin
