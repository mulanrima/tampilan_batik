<?php

use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KoleksiController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
Route::get('/pelatihan', [PelatihanController::class, 'index'])->name('pelatihan.index');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');