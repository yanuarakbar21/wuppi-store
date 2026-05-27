<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/category/{category}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/img/placeholder', [ImageController::class, 'placeholder'])->name('image.placeholder');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{order}/confirmation', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/tracking/show', [TrackingController::class, 'show'])->name('tracking.show');

Route::get('/api/products/search', [ShopController::class, 'search'])->name('api.products.search');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login')->withoutMiddleware('admin');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}/edit', [AdminController::class, 'edit'])->name('order.edit');
    Route::patch('/orders/{order}', [AdminController::class, 'update'])->name('order.update');
    Route::get('/orders/export/csv', [AdminController::class, 'exportCsv'])->name('orders.export');
    Route::get('/products/image/{product}', [AdminController::class, 'imageForm'])->name('product.image');
    Route::post('/products/image/{product}', [AdminController::class, 'uploadImage'])->name('product.image.upload');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout')->withoutMiddleware('admin');
});
