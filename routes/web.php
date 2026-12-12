<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::resource('products', ProductController::class)->except('show');
Route::get('products/{product}/movements', [StockMovementController::class, 'index'])
    ->name('products.movements.index');
Route::post('products/{product}/movements', [StockMovementController::class, 'store'])
    ->name('products.movements.store');
