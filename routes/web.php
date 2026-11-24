<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::view('/kas-operasional', 'kas-operasional')
        ->name('kas-operasional');

    Route::view('/pesanan', 'pesanan')
        ->name('pesanan');

    Route::view('/laporan', 'laporan')
        ->name('laporan');

    Route::view('/digital-twin', 'digital-twin')
        ->name('digital-twin');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
