<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('customers', CustomerController::class)->except(['show']);
Route::resource('cars', CarController::class)->except(['show']);
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
