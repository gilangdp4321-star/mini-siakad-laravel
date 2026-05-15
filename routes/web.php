<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MataKuliahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin', [DashboardController::class, 'admin'])->middleware('auth');

Route::get('/dosen', function () {
    return 'Dashboard Dosen';
})->middleware('auth');

Route::get('/mahasiswa', function () {
    return 'Dashboard Mahasiswa';
})->middleware('auth');

Route::resource('/matakuliah', MataKuliahController::class)->middleware('auth');

Route::resource('/nilai', NilaiController::class)->middleware('auth');

Route::resource('/jadwal', JadwalController::class)->middleware('auth');

require __DIR__.'/auth.php';