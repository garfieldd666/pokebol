<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PokemonCardController;
use App\Http\Controllers\WishlistController;

// Halaman Utama: Redirect ke Login
Route::get('/', function () { return redirect()->route('login'); });

// --- Guest Area (Hanya untuk yang belum login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Nama file di folder view adalah registrasi.blade.php
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Katalog publik (bisa diakses siapa saja)
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');

// --- Auth Area (Untuk user yang sudah login) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Fitur Wishlist (Folder: wishlist)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // --- Admin Only Area ---
    Route::middleware('role:admin')->group(function () {
        // Menggunakan PokemonCardController untuk manajemen data (CRUD)
        Route::get('/cards/create', [PokemonCardController::class, 'create'])->name('cards.create');
        Route::post('/cards', [PokemonCardController::class, 'store'])->name('cards.store');
        Route::get('/cards/{id}/edit', [PokemonCardController::class, 'edit'])->name('cards.edit');
        Route::put('/cards/{id}', [PokemonCardController::class, 'update'])->name('cards.update');
        Route::delete('/cards/{id}', [PokemonCardController::class, 'destroy'])->name('cards.destroy');
    });
});