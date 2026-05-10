<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Memanggil halaman utama website.
Route::get('/', [PageController::class, 'home'])->name('home');

// Memanggil halaman daftar layanan bengkel.
Route::get('/layanan', [PageController::class, 'layanan'])->name('layanan');

// Memanggil halaman galeri hasil pengerjaan.
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

// Memanggil halaman kontak dan pemesanan.
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
