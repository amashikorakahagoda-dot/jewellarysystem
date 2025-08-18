<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VendorController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login')
    ->middleware('guest');

Route::get('/register', [RegisteredUserController::class, 'create'])
                ->middleware('guest')
                ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::prefix('admin')->name('admin.')->group(function () {
   Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

   
   Route::resource('inventory', InventoryItemController::class);

   Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');

   Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

   Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');

   // Fixed route name here
   Route::get('/', function () {
        return redirect()->route('admin.inventory.index');
   });
});

});

