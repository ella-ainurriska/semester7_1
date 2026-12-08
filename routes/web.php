<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DasboardController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\NilaiController;

Route::get('/', [DasboardController::class, 'index'])->name('home');

Route::prefix('kecamatan')->name('kecamatan.')->group(function () {
    Route::get('/', [KecamatanController::class, 'index'])->name('index');
    Route::post('/', [KecamatanController::class, 'store'])->name('store');
    Route::put('/{kecamatan}', [KecamatanController::class, 'update'])->name('update');
    Route::delete('/{kecamatan}', [KecamatanController::class, 'destroy'])->name('destroy');
});

Route::prefix('kriteria')->name('kriteria.')->group(function () {
    Route::get('/', [KriteriaController::class, 'index'])->name('index');
    Route::post('/', [KriteriaController::class, 'store'])->name('store');
    Route::put('/{kriteria}', [KriteriaController::class, 'update'])->name('update');
    Route::delete('/{kriteria}', [KriteriaController::class, 'destroy'])->name('destroy');
});

Route::prefix('nilai')->name('nilai.')->group(function () {
    Route::get('/', [NilaiController::class, 'index'])->name('index');
    Route::post('/', [NilaiController::class, 'store'])->name('store');
    Route::delete('/{nilai}', [NilaiController::class, 'destroy'])->name('destroy');
});
