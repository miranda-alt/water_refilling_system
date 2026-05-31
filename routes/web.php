<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::resource('orders', OrderController::class);
Route::resource('customers', CustomerController::class);
Route::resource('products', ProductController::class);
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::view('/offline', 'offline');