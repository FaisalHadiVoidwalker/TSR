<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrderController::class, 'index'])->name('katalog');
Route::get('/katalog', [OrderController::class, 'catalog'])->name('katalog.produk');
Route::get('/katalog-produk', [OrderController::class, 'catalog']);
Route::get('/produk/{slug}', [OrderController::class, 'show'])->name('produk.detail');
Route::view('/tentang', 'about')->name('tentang');
Route::view('/checkout', 'checkout')->name('checkout');
Route::post('/checkout/process', [OrderController::class, 'process'])->name('order.process');
Route::get('/success', [OrderController::class, 'success'])->name('success');

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/products/status/{product}', [AdminController::class, 'updateStatus'])->name('products.status');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
});

require __DIR__ . '/auth.php';
