<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\LandingController;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\PembayaranController;

//LANDING
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/', function() {
    return view('welcome');
});

Route::get('/home', function() {
    return view('home');
});



// PRODUK CRUD
Route::resource('produk', ProdukController::class);

// PELANGGAN CRUD
Route::resource('pelanggan', PelangganController::class);

// TRANSAKSI
Route::resource('transaksi', TransaksiController::class);

// DETAIL TRANSAKSI
Route::resource('detail_transaksi', DetailTransaksiController::class);

// PEMBAYARAN
Route::resource('pembayaran', PembayaranController::class);