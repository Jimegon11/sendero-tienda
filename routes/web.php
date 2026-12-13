<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('guest')->controller(AccountController::class)->group(function () {
    Route::get('/registro', 'registerForm')->name('register');
    Route::post('/registro', 'register')->middleware('throttle:5,1');
    Route::get('/entrar', 'loginForm')->name('login');
    Route::post('/entrar', 'login')->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::controller(AccountController::class)->group(function () {
        Route::get('/cuenta', 'edit')->name('account.edit');
        Route::patch('/cuenta', 'update')->middleware('throttle:10,1')->name('account.update');
        Route::delete('/cuenta', 'destroy')->middleware('throttle:5,1')->name('account.destroy');
        Route::post('/salir', 'logout')->name('logout');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/carrito', 'index')->name('cart.index');
        Route::post('/carrito/{product}', 'store')->name('cart.store');
        Route::patch('/carrito/{product}', 'update')->name('cart.update');
        Route::delete('/carrito/{product}', 'destroy')->name('cart.destroy');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('/pedidos', 'index')->name('orders.index');
        Route::get('/pedidos/{order}', 'show')->whereNumber('order')->name('orders.show');
        Route::get('/compra', 'checkout')->name('orders.checkout');
        Route::post('/compra', 'store')->name('orders.store');
    });
});
