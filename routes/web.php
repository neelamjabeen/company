<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CaptchaController;  // ← Sirf ek baar import karo

Route::get('/', function () {
    return redirect('/products');
});

Route::resource('products', ProductController::class);

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');

// Properly configured CaptchaController with reCAPTCHA
Route::get('/contact', [CaptchaController::class, 'showForm'])->name('contact.form');
Route::post('/contact', [CaptchaController::class, 'submitForm'])->name('contact.submit');
