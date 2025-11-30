<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProdukController::class, ('index')])->name('products.index');
Route::get('/products/create', [ProdukController::class, ('create')])->name('products.create');
Route::post('/products/store', [ProdukController::class, ('store')])->name('products.store');
Route::get('/products/edit/{id}', [ProdukController::class, ('edit')])->name('products.edit');
Route::put('/products/update/{id}', [ProdukController::class, ('update')])->name('products.update');
Route::delete('/products/destroy/{id}', [ProdukController::class, ('destroy')])->name('products.destroy');


// Route::get('/mahasiswa', [MahasiswaController::class, ('index')])->name('mahasiswa.index');
// Route::get('/mahasiswa/create', [MahasiswaController::class, ('create')])->name('mahasiswa.create');
// Route::post('/mahasiswa/store', [MahasiswaController::class, ('store')])->name('mahasiswa.store');