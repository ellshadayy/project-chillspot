<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TempatController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (User & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama (Bisa untuk user melihat list tempat)
    Route::get('/dashboard', [TempatController::class, 'index'])->name('dashboard');
    
    // Fitur User Biasa
    Route::get('/random', [TempatController::class, 'kocokAcak'])->name('tempat.random');
    Route::get('/tempat/{id}', [TempatController::class, 'show'])->name('tempat.show');
    
    // Ulasan & Bookmark
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmark.index');
    Route::post('/bookmark', [BookmarkController::class, 'store'])->name('bookmark.store');
    Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Khusus Admin (Hanya bisa diakses jika role = admin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/panel', [AdminController::class, 'index'])->name('dashboard');
        
        // CRUD Tempat
        Route::get('/tempat/create', [AdminController::class, 'create'])->name('tempat.create');
        Route::post('/tempat/store', [AdminController::class, 'store'])->name('tempat.store');
        Route::get('/tempat/{id}/edit', [AdminController::class, 'edit'])->name('tempat.edit');
        Route::put('/tempat/{id}', [AdminController::class, 'update'])->name('tempat.update');
        Route::delete('/tempat/{id}', [AdminController::class, 'destroyTempat'])->name('tempat.destroy');
        
        // Kelola Ulasan oleh Admin
        Route::delete('/ulasan/{id}', [AdminController::class, 'destroyUlasan'])->name('ulasan.destroy');
    });
});

require __DIR__.'/auth.php';