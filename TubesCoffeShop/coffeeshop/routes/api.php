<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::get('/menu/get', [MenuController::class, 'index']);
Route::post('/menu/create', [MenuController::class, 'store']);
Route::patch('/menu/update/{id}', [MenuController::class, 'update']);
Route::delete('/menu/delete/{id}', [MenuController::class, 'destroy']);

Route::get('/pelanggan/get', [PelangganController::class, 'index']);
Route::post('/pelanggan/create', [PelangganController::class, 'store']);
Route::patch('/pelanggan/update/{id}', [PelangganController::class, 'update']);
Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy']);

Route::get('/pesanan/get', [PesananController::class, 'index']);
Route::post('/pesanan/create', [PesananController::class, 'store']);
Route::patch('/pesanan/update/{id}', [PesananController::class, 'update']);
Route::delete('/pesanan/delete/{id}', [PesananController::class, 'destroy']);