<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard.welcome');
});

// Route::get('/produk', function () {
//     return view('produk.produk');
// })->name('product');

Route ::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/edit/{id?}', [ProductController::class, 'edit'])->name('product.edit');
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

Route::get('/pelanggan', function () {
    return view('pelanggan.pelanggan');
})->name('customer');

Route::get('/supplier', function () {
    return view('supplier.supplier');
})->name('supplier');