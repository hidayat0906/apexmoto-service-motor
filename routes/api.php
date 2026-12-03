<?php

use App\Http\Controllers\Api\ServiceApiController;
use Illuminate\Support\Facades\Route;

// Pelanggan
Route::post('/pelanggan',           [ServiceApiController::class, 'storePelanggan']);
Route::get('/pelanggan',            [ServiceApiController::class, 'getPelanggan']);
Route::get('/pelanggan/{id}',       [ServiceApiController::class, 'showPelanggan']);

// Kendaraan
Route::post('/kendaraan',           [ServiceApiController::class, 'storeKendaraan']);
Route::get('/kendaraan',            [ServiceApiController::class, 'getKendaraan']);
Route::get('/kendaraan/{id}',       [ServiceApiController::class, 'showKendaraan']);

// Daftar Service
Route::post('/daftar-service',      [ServiceApiController::class, 'storeDaftarService']);
Route::get('/daftar-service',       [ServiceApiController::class, 'getDaftarService']);
Route::get('/daftar-service/{id}',  [ServiceApiController::class, 'showDaftarService']);

// Data Service
Route::post('/data-service',        [ServiceApiController::class, 'storeDataService']);
Route::get('/data-service',         [ServiceApiController::class, 'getDataService']);
Route::get('/data-service/servis/{id_servis}', [ServiceApiController::class, 'showDataServiceByServis']);
Route::get('/data-service/{id}',    [ServiceApiController::class, 'showDataService'])->whereNumber('id');

// Pembayaran
Route::post('/pembayaran',          [ServiceApiController::class, 'storePembayaran']);
Route::get('/pembayaran',           [ServiceApiController::class, 'getPembayaran']);
Route::get('/pembayaran/servis/{id_servis}', [ServiceApiController::class, 'showPembayaranByServis']);
Route::get('/pembayaran/{id}',      [ServiceApiController::class, 'showPembayaran'])->whereNumber('id');
