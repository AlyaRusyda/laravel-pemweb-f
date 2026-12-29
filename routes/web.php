<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Halaman publik (tanpa login): landing page, katalog, dan detail barang
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');

// 2. Halaman yang wajib login. Setiap user bisa membeli sekaligus menjual.
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Sisi penjual: kelola barang milik sendiri
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my');
    Route::resource('products', ProductController::class)->except(['index', 'show']);

    // Sisi pembeli: pesan barang dan lihat riwayat pembelian
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/products/{product}/order', [OrderController::class, 'store'])->name('orders.store');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Sisi penjual: pesanan masuk dan perubahan status transaksi
    Route::get('/orders/incoming', [OrderController::class, 'incoming'])->name('orders.incoming');
    Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

    // Kategori (khusus admin, dicek di controller)
    Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
