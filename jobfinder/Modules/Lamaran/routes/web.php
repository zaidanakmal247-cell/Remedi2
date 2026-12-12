<?php

use Illuminate\Support\Facades\Route;
use Modules\Lamaran\Http\Controllers\LamaranController;

Route::middleware('auth')->prefix('lamaran')->name('lamaran.')->group(function () {
    Route::get('/', [LamaranController::class, 'index'])->name('index');
    Route::get('/data', [LamaranController::class, 'data'])->name('data');
    Route::delete('/{lamaran}', [LamaranController::class, 'destroy'])->name('destroy');

    Route::middleware('role:pelamar')->group(function () {
        Route::post('/', [LamaranController::class, 'store'])->name('store');
        Route::put('/{lamaran}', [LamaranController::class, 'update'])->name('update');
    });
});
