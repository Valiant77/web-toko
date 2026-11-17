<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\TransactionController;

Route::prefix('entry')->group(function () {
    Route::get('/login', [UserController::class, 'login'])->name('login');
    Route::post('/authenticate', [UserController::class, 'authenticate'])->name('authenticate');

    Route::get('/register', [UserController::class, 'create'])->name('user.create');
    Route::post('/register', [UserController::class, 'store'])->name('user.store');

    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

Route::prefix('dashboard')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin');

        Route::get('/merchants', [AdminController::class, 'merchants'])->name('admin.merchants');
        Route::put('/merchants/{merchant}', [AdminController::class, 'updateMerchant'])->name('admin.merchants.update');
        Route::delete('/merchants/{merchant}', [AdminController::class, 'deleteMerchant'])->name('admin.merchants.delete');

        Route::get('/stalls', [AdminController::class, 'stalls'])->name('admin.stalls');
        Route::put('/stalls/{stall}', [AdminController::class, 'updateStall'])->name('admin.stalls.update');
        Route::delete('/stalls/{stall}', [AdminController::class, 'deleteStall'])->name('admin.stalls.delete');
    });
    Route::prefix('merchant')->middleware('role:merchant')->group(function () {
        Route::get('/', [MerchantController::class, 'index'])->name('merchant');
        
        Route::get('/profile', [MerchantController::class, 'profile'])->name('merchant.profile');
        Route::get('/profile/edit', [MerchantController::class, 'edit'])->name('merchant.profile.edit');
        Route::put('/profile', [MerchantController::class, 'update'])->name('merchant.profile.update');

        Route::get('/stall', [StallController::class, 'stall'])->name('merchant.stall');
        Route::get('/stall/create', [StallController::class, 'create'])->name('merchant.stall.create');
        Route::post('/stall/create', [StallController::class, 'store'])->name('merchant.stall.store');
        Route::get('/stall/{stall}/edit', [StallController::class, 'edit'])->name('merchant.stall.edit');
        Route::put('/stall/{stall}', [StallController::class, 'update'])->name('merchant.stall.update');

        Route::get('/products', [ProductController::class, 'index'])->name('merchant.products');
        Route::get('/products/create', [ProductController::class, 'create'])->name('merchant.products.create');
        Route::post('/products/create', [ProductController::class, 'store'])->name('merchant.products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('merchant.products.detail');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('merchant.products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('merchant.products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('merchant.products.delete');

        Route::get('/cashier', [CashierController::class, 'index'])->name('merchant.cashier');
        Route::post('/cashier/{transaction}/cart/add', [CashierController::class, 'addToCart'])->name('merchant.cart.add');
        Route::post('/cashier/{transaction}/cart/take', [CashierController::class, 'takeFromCart'])->name('merchant.cart.take');
        Route::delete('/cashier/{transaction}/cart/remove', [CashierController::class, 'removeFromCart'])->name('merchant.cart.remove');
        Route::post('/cashier/{transaction}/checkout', [CashierController::class, 'checkout'])->name('merchant.cart.checkout');

        Route::get('/transactions', [TransactionController::class, 'index'])->name('merchant.transactions');
    });
});

Route::redirect('/', '/entry/login');

