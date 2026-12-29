<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute API FlipPlay (Modul 5: JWT Auth, Middleware, Role & File Upload)
|--------------------------------------------------------------------------
*/

// 1. Autentikasi JWT (Public & Protected)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('me', [AuthController::class, 'me'])->name('auth.me');
    });
});

// 2. Public Routes (Katalog Media dapat dilihat tanpa login)
Route::get('media', [MediaController::class, 'index'])->name('media.index');
Route::get('media/{medium}', [MediaController::class, 'show'])->name('media.show');

// 3. Protected Routes (Wajib login dengan Bearer Token JWT)
Route::middleware('auth:api')->group(function () {
    // Manajemen Pengguna
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Custom Actions: Relasi Koleksi Media Pengguna (Hanya untuk role 'user')
    Route::middleware('role:user')->prefix('users/{userId}/collection')->group(function () {
        Route::get('/', [CollectionController::class, 'index'])->name('users.collection.index');
        Route::post('/', [CollectionController::class, 'addMedia'])->name('users.collection.store');
        Route::delete('/{mediaId}', [CollectionController::class, 'removeMedia'])->name('users.collection.destroy');
    });

    // 4. Creator Studio (Hanya untuk role 'creator')
    Route::middleware('role:creator')->prefix('creator')->group(function () {
        Route::get('media', [MediaController::class, 'index'])->name('creator.media.index');
        Route::post('media', [MediaController::class, 'store'])->name('creator.media.store');
        Route::get('media/{medium}', [MediaController::class, 'show'])->name('creator.media.show');
        Route::match(['put', 'patch'], 'media/{medium}', [MediaController::class, 'update'])->name('creator.media.update');
        Route::delete('media/{medium}', [MediaController::class, 'destroy'])->name('creator.media.destroy');
    });

    // Proteksi CRUD Master Media (hanya creator)
    Route::middleware('role:creator')->group(function () {
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::match(['put', 'patch'], 'media/{medium}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');
    });
});
