<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Admin dan pembaca boleh melihat daftar buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    // Hanya admin yang boleh mengelola buku
    Route::middleware('admin')->group(function () {
        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);
    });
});