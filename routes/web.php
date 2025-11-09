<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;

Route::get('/', function () {
    return view('welcome');
});
// Rute untuk Homepage (Daftar Berita)
Route::get('/', [BeritaController::class, 'index'])->name('home');

// Rute untuk Detail Berita (berdasarkan slug)
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');