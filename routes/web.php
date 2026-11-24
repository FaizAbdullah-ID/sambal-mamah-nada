<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog-varian', [KatalogController::class, 'index'])->name('katalog');
Route::view('/lokasi-toko', 'lokasi')->name('lokasi');
Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/kontak', 'kontak')->name('kontak');
