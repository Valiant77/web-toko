<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StallController;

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
    });
    Route::prefix('merchant')->middleware('role:merchant')->group(function () {
        Route::get('/', [MerchantController::class, 'index'])->name('merchant');
        
        Route::get('/profile', [MerchantController::class, 'profile'])->name('merchant.profile');
        Route::get('/profile/edit', [MerchantController::class, 'edit'])->name('merchant.profile.edit');
        Route::put('/profile', [MerchantController::class, 'update'])->name('merchant.profile.update');

        Route::get('/stall', [StallController::class, 'stall'])->name('merchant.stall');
        Route::get('/create', [StallController::class, 'create'])->name('merchant.stall.create');
        Route::post('/create', [StallController::class, 'store'])->name('merchant.stall.store');
        Route::get('/stall/{stall}/edit', [StallController::class, 'edit'])->name('merchant.stall.edit');
        Route::put('/stall/{stall}', [StallController::class, 'update'])->name('merchant.stall.update');
    });
});

Route::get('/', function () {
    return view('entry');
});

