<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
    Route::get('/home', function () {
        return view('home');
    });
    
    Route::get('/buku', function () {
        return view('buku');
    });

    Route::get('/kategori', function () {
        return view('kategori');
    });

    Route::get('/anggota', function () {
        return view('anggota');
    });

    Route::get('/peminjaman', function () {
        return view('peminjaman');
    });


    // ANGGOTA
    Route::get('/dashboard-anggota', function () {
        return view('dashboard-anggota');
    });

    Route::get('/daftar-buku', function () {
        return view('daftar-buku');
    });

    Route::get('/riwayat-peminjaman', function () {
        return view('riwayat-peminjaman');
    });

    

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
