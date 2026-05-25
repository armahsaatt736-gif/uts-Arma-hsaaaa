<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangHilangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/barang', [BarangHilangController::class, 'index']);
Route::get('/barang/create', [BarangHilangController::class, 'create']);
Route::post('/barang/store', [BarangHilangController::class, 'store']);
Route::get('/barang/edit/{id}', [BarangHilangController::class, 'edit']);
Route::post('/barang/update/{id}', [BarangHilangController::class, 'update']);
Route::get('/barang/delete/{id}', [BarangHilangController::class, 'destroy']);
Route::get('/barang/approve/{id}', [BarangHilangController::class, 'approve']);