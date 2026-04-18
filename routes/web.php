<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Auth::routes();

Route::group(['middleware' => 'auth'], function () {
    // Protected routes that require authentication
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/profile', [App\Http\Controllers\HomeController::class, 'profile'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\HomeController::class, 'profile_update'])->name('profile.update');
    Route::get('/ubah-password', [App\Http\Controllers\HomeController::class, 'password'])->name('password.index');
    Route::post('/ubah-password', [App\Http\Controllers\HomeController::class, 'password_update'])->name('password.update');

    Route::resource('/admin', App\Http\Controllers\AdminController::class);

    Route::resource('/anggota', App\Http\Controllers\AnggotaController::class);
    Route::resource('/buku', App\Http\Controllers\BukuController::class);
    Route::resource('/kategori', App\Http\Controllers\KategoriController::class);

    // Add more protected routes here
});
