<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TransaksiController;
use App\Models\Transaksi;

Route::get('/', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('dashboard', function () {
    return view('dashboard.index');
})->middleware('auth')->name('dashboard');

Route::resource('/dashboard/barangs', BarangController::class)->middleware('auth');

Route::get('/cart', [TransaksiController::class, 'index'])->name('transaksi.index')->middleware('auth');
Route::post('/cart', [TransaksiController::class, 'store'])->name('transaksi.store');

Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi');
Route::delete('/dashboard/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
Route::get('/barang', [TransaksiController::class, 'getBarang'])->name('barang');