<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Web\ServiceOrderController;
use App\Http\Controllers\Web\WebOrdersController;
use App\Http\Controllers\Web\WebCustomerController;
use App\Http\Controllers\Web\WebProdukController;
use App\Http\Controllers\Web\WebKategoriController;
use App\Http\Controllers\Web\WebJenisServiceController;
use App\Http\Controllers\Web\WebLaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Service Orders (Booking)
Route::get('/service-orders',         [ServiceOrderController::class, 'index'])->name('service-orders.index');
Route::get('/service-orders/create',  [ServiceOrderController::class, 'create'])->name('service-orders.create');
Route::post('/service-orders',        [ServiceOrderController::class, 'store'])->name('service-orders.store');
Route::get('/service-orders/{id}',    [ServiceOrderController::class, 'show'])->name('service-orders.show');
Route::patch('/service-orders/{id}',  [ServiceOrderController::class, 'update'])->name('service-orders.update');

// Orders (Produk)
Route::get('/orders',      [WebOrdersController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [WebOrdersController::class, 'show'])->name('orders.show');

// Customers
Route::get('/customers',      [WebCustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/{id}', [WebCustomerController::class, 'show'])->name('customers.show');

// Produk
Route::get('/produk',           [WebProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create',    [WebProdukController::class, 'create'])->name('produk.create');
Route::post('/produk',          [WebProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/{id}/edit', [WebProdukController::class, 'edit'])->name('produk.edit');
Route::patch('/produk/{id}',    [WebProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}',   [WebProdukController::class, 'destroy'])->name('produk.destroy');

// Kategori
Route::get('/kategori',        [WebKategoriController::class, 'index'])->name('kategori.index');
Route::post('/kategori',       [WebKategoriController::class, 'store'])->name('kategori.store');
Route::patch('/kategori/{id}', [WebKategoriController::class, 'update'])->name('kategori.update');
Route::delete('/kategori/{id}',[WebKategoriController::class, 'destroy'])->name('kategori.destroy');

// Jenis Service
Route::get('/jenis-service',           [WebJenisServiceController::class, 'index'])->name('jenis-service.index');
Route::post('/jenis-service',          [WebJenisServiceController::class, 'store'])->name('jenis-service.store');
Route::patch('/jenis-service/{id}',    [WebJenisServiceController::class, 'update'])->name('jenis-service.update');
Route::delete('/jenis-service/{id}',   [WebJenisServiceController::class, 'destroy'])->name('jenis-service.destroy');

// Laporan
Route::get('/laporan', [WebLaporanController::class, 'index'])->name('laporan.index');
