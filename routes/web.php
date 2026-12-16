<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('switch-back', [UserController::class, 'switchBack'])->name('users.switch-back');

    // Admin only. Keep this above the product "show" route,
    // otherwise /products/create is read as a product id.
    Route::middleware('can:admin')->group(function () {
        Route::post('users/{user}/switch', [UserController::class, 'switchTo'])->name('users.switch');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('products', ProductController::class)->except(['index', 'show']);
    });

    // Admin and staff.
    Route::resource('products', ProductController::class)->only(['index', 'show']);
    Route::resource('transactions', StockTransactionController::class)->only(['index', 'create', 'store']);
});
