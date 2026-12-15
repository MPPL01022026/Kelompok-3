<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CashOperasionalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DigitalTwinController;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // MANAJEMEN PRODUK
    Route::get('/produk', [MenuController::class, 'index'])
        ->name('produk.index');

    Route::post('/produk', [MenuController::class, 'store'])
        ->name('produk.store');

    Route::put('/produk/{produk}', [MenuController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{produk}', [MenuController::class, 'destroy'])
        ->name('produk.destroy');

    // MANAJEMEN PESANAN
    Route::get('/pesanan', [OrderController::class, 'index'])
        ->name('pesanan.index');

    Route::post('/pesanan/hari-ini', [OrderController::class, 'createToday'])
        ->name('pesanan.hari-ini');

    Route::post('/pesanan', [OrderController::class, 'store'])
        ->name('pesanan.store');

    Route::get('/pesanan/{pesanan}', [OrderController::class, 'show'])
        ->name('pesanan.show');

    Route::put('/pesanan/{pesanan}', [OrderController::class, 'update'])
        ->name('pesanan.update');

    Route::patch('/pesanan/{pesanan}/status', [OrderController::class, 'updateStatus'])
        ->name('pesanan.status');

    Route::post('/pesanan/{pesanan}/pembayaran', [OrderController::class, 'recordPayment'])
        ->name('pesanan.pembayaran');

    Route::get('/pesanan/{pesanan}/riwayat', [OrderController::class, 'activities'])
        ->name('pesanan.riwayat');

    Route::delete('/pesanan/{pesanan}', [OrderController::class, 'destroy'])
        ->name('pesanan.destroy');

    // KAS & OPERASIONAL
    Route::get('/kas-operasional', [CashOperasionalController::class, 'index'])
        ->name('kas-operasional');

    Route::post('/kas-operasional/tanggal', [CashOperasionalController::class, 'selectDate'])
        ->name('kas-operasional.tanggal');

    Route::post('/kas-operasional', [CashOperasionalController::class, 'store'])
        ->name('kas-operasional.store');

    Route::put('/kas-operasional/{entry}', [CashOperasionalController::class, 'update'])
        ->name('kas-operasional.update');

    Route::delete('/kas-operasional/{entry}', [CashOperasionalController::class, 'destroy'])
        ->name('kas-operasional.destroy');

    // LAPORAN
    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('laporan');

    Route::post('/laporan/{orderDay}/pdf', [ReportController::class, 'download'])
        ->name('laporan.pdf');


    Route::get('/digital-twin', [DigitalTwinController::class, 'index'])
    ->name('digital-twin');
    Route::patch('/digital-twin/tables/{code}/status', [DigitalTwinController::class, 'updateStatus'])
    ->name('digital-twin.update-status');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
