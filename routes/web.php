<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.landing-page');
});
Route::get('/aboutus', function () {
    return view('aboutus-page');
});
