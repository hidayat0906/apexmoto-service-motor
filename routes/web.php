<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceMotorController;

Route::get('/', [ServiceMotorController::class, 'index']);
Route::get('/pelanggan/{id}', [ServiceMotorController::class, 'showPelanggan'])->name('pelanggan.show');
Route::get('/kendaraan/{no_plat}', [ServiceMotorController::class, 'showKendaraan'])->name('kendaraan.show');
Route::get('/daftar-service/{id}', [ServiceMotorController::class, 'showDaftarService'])->name('daftar-service.show');
Route::get('/data-service/{id}', [ServiceMotorController::class, 'showDataService'])->name('data-service.show');
Route::get('/pembayaran/{id}', [ServiceMotorController::class, 'showPembayaran'])->name('pembayaran.show');

Route::post('/pelanggan', [ServiceMotorController::class, 'storePelanggan'])->name('pelanggan.store');
Route::post('/kendaraan', [ServiceMotorController::class, 'storeKendaraan'])->name('kendaraan.store');
Route::post('/daftar-service', [ServiceMotorController::class, 'storeDaftarService'])->name('daftar-service.store');
Route::post('/data-service', [ServiceMotorController::class, 'storeDataService'])->name('data-service.store');
Route::post('/pembayaran', [ServiceMotorController::class, 'storePembayaran'])->name('pembayaran.store');
