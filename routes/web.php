<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PokemonCardController;
use App\Http\Controllers\WishlistController;

// Utama ke Login
Route::get('/', function () { return redirect()->route('login'); });

// Katalog Publik
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');

// Guest Area
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Auth Area
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Wishlist (Nama tunggal sesuai folder)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Admin Area
    Route::middleware('role:admin')->group(function () {
        Route::get('/cards/create', [PokemonCardController::class, 'create'])->name('cards.create');
        Route::post('/cards', [PokemonCardController::class, 'store'])->name('cards.store');
        Route::get('/cards/{id}/edit', [PokemonCardController::class, 'edit'])->name('cards.edit');
        Route::put('/cards/{id}', [PokemonCardController::class, 'update'])->name('cards.update');
        Route::delete('/cards/{id}', [PokemonCardController::class, 'destroy'])->name('cards.destroy');
    });
});