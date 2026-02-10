<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CartApiController;

// Public API Routes (for Next.js Frontend)
Route::prefix('v1')->group(function () {
    // Products
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    Route::get('/products/category/{categoryId}', [ProductApiController::class, 'byCategory']);
    Route::get('/products/search/{query}', [ProductApiController::class, 'search']);
    
    // Categories
    Route::get('/categories', [CategoryApiController::class, 'index']);
    Route::get('/categories/{id}', [CategoryApiController::class, 'show']);
    
    // Cart & Orders (placeholder for future)
    Route::post('/cart/add', [CartApiController::class, 'add']);
    Route::post('/orders', [CartApiController::class, 'createOrder']);
});
