<?php

use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


// all route here 
Route::get('/', [UserController::class, 'home'])->name('home');


Route::prefix('admin')->group(function () {
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::post('/product/{id}', [ProductController::class, 'update'])->name('product.update');

    Route::get('/slider', [SliderController::class, 'index'])->name('slider.index');
    Route::post('/slider', [SliderController::class, 'store'])->name('slider.store');
    Route::delete('/slider/{id}', [SliderController::class, 'destroy'])->name('slider.destroy');
});

Route::post('/order', [OrderController::class, 'store']);

Route::prefix('admin')->group(function () {
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
    Route::put('/order/{id}', [OrderController::class, 'update'])->name('order.update');
    Route::delete('/order/{id}', [OrderController::class, 'destroy'])->name('order.delete');

    Route::get('/detailes/{id}', [OrderController::class, 'detailes'])->name('order.detailes');
    Route::put('/order/{id}/quantity', [OrderController::class, 'updateQuantity'])->name('order.quantity.update');
});



Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link created';
});

// include route
require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';
