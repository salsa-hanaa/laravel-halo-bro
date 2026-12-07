<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', function () {
    return view('welcome');
});

// Route sederhana - langsung return string
Route::get('/halo', function () {
    return "Halo, bro";
});

// Route menggunakan Controller
Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
