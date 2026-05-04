<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PenaksirController;
use App\Http\Controllers\SkkpController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\UserController;

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/', function () {
        return redirect('/dashboard');
    });

    Route::resource('skkp', SkkpController::class);
    Route::resource('dokumen', DokumenController::class);
    Route::resource('penaksir', PenaksirController::class);
    Route::resource('petugas', PetugasController::class);
    Route::resource('user', UserController::class);

});
