<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::resource('products', ProductController::class)->only([
    'index', 'store', 'destroy',
]);

Route::post('products/{product}/movements', [StockMovementController::class, 'store'])
    ->name('products.movements.store');
