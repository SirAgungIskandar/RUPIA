<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.landing-page');
});

Route::get('/dashboard', function () {
    return view('page.dashboard-page');
});

Route::get('/laporan', function () {
    return view('page.laporan-page');
});
Route::get('/about', function () {
    return view('Aboutus-page');
});

Route::redirect('/aboutus', '/about');


