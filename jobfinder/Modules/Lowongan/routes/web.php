<?php

use Illuminate\Support\Facades\Route;
use Modules\Lowongan\Http\Controllers\LowonganController;

// Semua user yang login boleh melihat daftar lowongan.
Route::middleware('auth')->get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');

// Tambah, edit, dan hapus hanya untuk admin.
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('lowongan', LowonganController::class)
        ->parameters(['lowongan' => 'lowongan'])
        ->except(['index', 'show']);
});
