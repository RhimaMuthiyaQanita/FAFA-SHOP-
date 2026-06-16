<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;

// ─── Public ───────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/informasi', [HomeController::class, 'informasi'])->name('informasi');
Route::get('/bantuan', [HomeController::class, 'bantuan'])->name('bantuan');

// Katalog
Route::get('/koleksi-hijab',  [ProductController::class, 'hijab'])->name('koleksi.hijab');
Route::get('/koleksi-buket',  [ProductController::class, 'buket'])->name('koleksi.buket');
Route::get('/best-seller',    [ProductController::class, 'bestseller'])->name('bestseller');
Route::get('/produk/{slug}',  [ProductController::class, 'show'])->name('products.show');

// Search
Route::get('/cari', [SearchController::class, 'index'])->name('search');

// ─── Auth Required ────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Wishlist
    Route::get('/wishlist',            [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Order
    Route::get('/pesan',          [OrderController::class, 'create'])->name('order.create');
    Route::post('/pesan',         [OrderController::class, 'store'])->name('order.store');
    Route::get('/pesan/whatsapp', [OrderController::class, 'whatsapp'])->name('order.whatsapp');

    // Profile
    Route::get('/akun',             [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/akun',           [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/akun/password',  [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/akun',          [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Admin ────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::post('products/{product}/images', [\App\Http\Controllers\Admin\ProductController::class, 'uploadImage'])->name('products.upload-image');
    Route::delete('products/{product}/images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.delete-image');

    // Kategori
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Pesanan
    Route::get('orders/create', [\App\Http\Controllers\Admin\OrderController::class, 'create'])->name('orders.create');
    Route::post('orders/store', [\App\Http\Controllers\Admin\OrderController::class, 'store'])->name('orders.store');
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
});

require __DIR__ . '/auth.php';
