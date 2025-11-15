<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route to display the main page (form and table)
Route::get('/', [ProductController::class, 'index']);

// Route to handle form submission via AJAX (saving data)
Route::post('/product', [ProductController::class, 'store'])->name('product.store');

// Route to fetch all existing data for the table
Route::get('/product/data', [ProductController::class, 'getData'])->name('product.data');