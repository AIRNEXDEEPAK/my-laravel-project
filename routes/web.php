<?php

use App\Http\Controllers\AcceptController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Productscontroller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\ReturnController;
use Illuminate\Support\Facades\Route;

// =====================
// Public Routes
// =====================
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
});

// =====================
// Product Routes (For Super Admin only)
// =====================
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    
    Route::get('/Products', [Productscontroller::class, 'index'])->name('Products');
    Route::get('/Products/Add', [Productscontroller::class, 'ccreate'])->name('Products.Create');
    Route::post('/Products/store', [Productscontroller::class, 'store'])->name('proudct.store');
    Route::get('/products/{id}/edit', [Productscontroller::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [Productscontroller::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [Productscontroller::class, 'destroy'])->name('product.destroy');

    
});


Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/platforms', [PlatformController::class, 'index'])->name('platforms.index');
    Route::post('/platforms/store', [PlatformController::class, 'store'])->name('platforms.store');
});



Route::middleware(['auth', 'role:super_admin'])->group(function () {
    // Admin Dashboard
    Route::get('/admin', [AuthController::class, 'index'])->name('admin.index');

    // Show registration form & register new admin/editor
    Route::get('/showRegisterForm', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Edit user (admin/editor)
    Route::get('/admin/users/{user}/edit', [AuthController::class, 'edit'])->name('admin.users.edit');

    // Update user
    Route::put('/admin/users/{user}', [AuthController::class, 'update'])->name('admin.users.update');

    // Delete user
    Route::delete('/admin/users/{id}', [AuthController::class, 'destroy'])->name('admin.users.destroy');

// ✅ routes/web.php
Route::patch('/admin/users/{id}/toggle-status', [AuthController::class, 'toggleStatus'])->name('admin.users.toggleStatus');


});

// =====================
// Editor Routes (Only Orders & Returns)
// =====================
Route::middleware(['auth', 'role:editor'])->group(function () {
  


    Route::get('/returns', function () {
        return 'Returns Page for Editor';
    })->name('returns.index');
});

// =====================
// Auth Routes
// =====================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register
   
});


Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Change Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');

    Route::get('/orders/create', [OrdersController::class, 'create'])->name('orders.create');
    Route::post('/orders/store', [OrdersController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrdersController::class, 'show']);
    Route::get('/orders/{id}/edit', [OrdersController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}', [OrdersController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{id}', [OrdersController::class, 'destroy'])->name('orders.destroy');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');

    Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/returns/store', [ReturnController::class, 'store'])->name('returns.store');
 
    Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show');
    Route::get('/returns/{id}/edit', [ReturnController::class, 'edit'])->name('returns.edit');
    Route::put('/returns/{id}', [ReturnController::class, 'update'])->name('returns.update');
    Route::delete('/returns/{id}', [ReturnController::class, 'destroy'])->name('returns.destroy');

   
});
Route::middleware(['auth'])->group(function () {
    Route::get('accepts', [AcceptController::class, 'index'])->name('accepts.index');
    Route::post('accepts', [AcceptController::class, 'store'])->name('accepts.store');  
    Route::get('accepts/{id}', [AcceptController::class, 'show'])->name('accepts.show');
    Route::put('accepts/{id}', [AcceptController::class, 'update'])->name('accepts.update');
    Route::delete('accepts/{id}', [AcceptController::class, 'destroy'])->name('accepts.destroy');
});
