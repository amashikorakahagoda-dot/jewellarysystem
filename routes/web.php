<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\AccountsController;
use App\Http\Controllers\SuperAdmin\AccountVendorController;
use App\Http\Controllers\SuperAdmin\AccountStaffController;
use App\Http\Controllers\SuperAdmin\ProductsController;
use App\Http\Controllers\SuperAdmin\superInventoryItemController;
use App\Http\Controllers\SuperAdmin\superSalesController;
use App\Http\Controllers\SuperAdmin\UsersController;
use App\Http\Controllers\SuperAdmin\AnalyticsController;
use App\Http\Controllers\SuperAdmin\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

Route::prefix('admin')->name('admin.')->group(function () {
   Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});    

// Handle login POST
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

// Admin dashboard (protected)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('inventory', InventoryItemController::class);

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
});

Route::middleware(['auth'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');

    Route::get('/accounts', [AccountsController::class, 'index'])->name('accounts');

    Route::get('/vendors', [AccountVendorController::class, 'index'])->name('vendors.index');

    Route::get('/staff', [AccountStaffController::class, 'index'])->name('staff.index');

    // FIXED PRODUCTS ROUTES
    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/products/add', [ProductsController::class, 'add'])->name('products.add');
    Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/edit/{id}', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('/products/update/{id}', [ProductsController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductsController::class, 'destroy'])
            ->name('products.destroy');


    Route::get('/inventory', [superInventoryItemController::class,'index'])->name('inventory');

    Route::get('/sales', [superSalesController::class, 'index'])->name('sales');

    Route::get('/users', [UsersController::class, 'index'])->name('users');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general.update');
    Route::post('/settings/gold', [SettingController::class, 'updateGold'])->name('settings.gold.update');
});

Route::prefix('password')->name('password.')->group(function () {
    // Show password recovery form
    Route::get('/reset', [ForgotPasswordController::class, 'showForgotForm'])->name('request');
    
    // Send reset email with verification code
    Route::post('/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('email');
    
    // Verify 6-digit code
    Route::post('/verify', [ForgotPasswordController::class, 'verifyCode'])->name('verify');
    
    // Reset password with new password
    Route::post('/reset', [ForgotPasswordController::class, 'resetPassword'])->name('update');
    
    // Resend verification code
    Route::post('/resend', [ForgotPasswordController::class, 'resendCode'])->name('resend');
});