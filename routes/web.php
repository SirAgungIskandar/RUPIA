<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.landing-page');
});

Route::get('/dashboard', function () {
    return view('page.dashboard-page');
});

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/about/photo/{id}', [AboutController::class, 'photo'])->name('about.photo');

Route::redirect('/aboutus', '/about');

Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');