<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Catálogo y productos
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Autenticación y registro de usuarios
Route::middleware('guest')->group(function (): void {
    Route::get('/registro', [UserController::class, 'showRegister'])->name('register');
    Route::post('/registro', [UserController::class, 'register'])->name('register.store');
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

// Rutas autenticadas (perfil, carrito y pedidos)
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // Cuenta de usuario
    Route::get('/perfil', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [UserController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [UserController::class, 'destroy'])->name('profile.destroy');

    // Carrito de compra
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/item/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/item/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout y pedidos
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pedidos/{order}/cancelar', [OrderController::class, 'cancel'])->name('orders.cancel');
});
