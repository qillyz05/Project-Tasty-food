<?php

use App\Http\Controllers\HomeController; 
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;

// ==================== FRONTEND (HALAMAN UTAMA) ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [ContactMessageController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('kontak.store');

// ==================== BACKEND / ADMIN (CRUD) ====================
Route::prefix('admin')->name('admin.')->group(function () {
    // CRUD Berita
    Route::resource('news', NewsController::class)->except(['show']);
    
    // CRUD Galeri
    Route::resource('galleries', GalleryController::class)->except(['show', 'edit', 'update']);
});
