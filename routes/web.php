<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Models\User; // Adjust based on your User model location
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