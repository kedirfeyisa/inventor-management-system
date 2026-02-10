<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\UserController;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// ROOT - Redirect to Admin
Route::get('/', function () {
    return redirect('/admin');
});

// ADMIN ROUTES (Backend Management) - Protected by authentication
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products - All roles can access
    Route::resource('products', ProductController::class);
    
    // Categories - All roles can access
    Route::resource('categories', CategoryController::class);
    
    // Suppliers - Admin and Manager only
    Route::resource('suppliers', SupplierController::class)
        ->middleware('role:admin,manager');
    
    // Stock Movements - All roles can access
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['index', 'create', 'store']);
    
    // User Management - Admin only
    Route::resource('users', UserController::class)
        ->middleware('role:admin');
    
    // User Approval Routes - Admin only
    Route::post('users/{user}/approve', [UserController::class, 'approve'])
        ->name('users.approve')
        ->middleware('role:admin');
    Route::post('users/{user}/reject', [UserController::class, 'reject'])
        ->name('users.reject')
        ->middleware('role:admin');
});
