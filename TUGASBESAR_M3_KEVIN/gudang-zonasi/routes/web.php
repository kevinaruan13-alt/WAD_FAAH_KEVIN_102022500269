<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TataLetakController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/tata-letak');

    // Admin dan karyawan: lihat daftar dan cari
    Route::get('/tata-letak', [TataLetakController::class, 'index'])->name('tata-letak.index');

    // Hanya admin: tambah, edit, hapus
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('tata-letak', TataLetakController::class)
            ->except(['index', 'show'])
            ->parameters(['tata-letak' => 'tataLetak']);
    });
});

Route::get('/api/tata-letak', function () {
    return \App\Models\TataLetak::all();
});