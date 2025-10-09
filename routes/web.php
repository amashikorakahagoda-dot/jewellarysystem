<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SalesController;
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
use App\Http\Controllers\SuperAdmin\AdminsController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;


// Recent activities (accessible to superadmin)
Route::get('/superadmin/recent-activities', [ActivityController::class, 'fetchRecent'])
     ->name('recent.activities')
     ->middleware(['auth', 'role:super_admin']);

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');


// Password reset routes
Route::prefix('password')->name('password.')->group(function () {
    Route::get('/reset', [ForgotPasswordController::class, 'showForgotForm'])->name('request');
    Route::post('/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('email');
    Route::post('/verify', [ForgotPasswordController::class, 'verifyCode'])->name('verify');
    Route::post('/reset', [ForgotPasswordController::class, 'resetPassword'])->name('update');
    Route::post('/resend', [ForgotPasswordController::class, 'resendCode'])->name('resend');
});

// Admin routes (protected by auth and role:admin middleware)
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/events', [DashboardController::class, 'events'])->name('dashboard.events');
    Route::get('/dashboard/events/create', [DashboardController::class, 'createEvent'])->name('dashboard.events.create');
    Route::post('/dashboard/events/store', [DashboardController::class, 'storeEvent'])->name('dashboard.events.store');
    Route::get('/admin/dashboard/events', [DashboardController::class, 'events'])->name('admin.dashboard.events');
    Route::get('/admin/event-notifications', [DashboardController::class, 'getEventNotifications'])
     ->name('admin.event.notifications'); 
    Route::get('admin/notifications', [DashboardController::class, 'getNotifications'])->name('admin.notifications');
    Route::post('admin/notifications/mark-all-read', [DashboardController::class, 'markAllRead'])->name('admin.notifications.markAllRead');

    // Inventory Routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.add');
    Route::get('/inventory/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('/inventory/export', [InventoryController::class, 'export'])->name('inventory.export');
    Route::post('/inventory/import', [InventoryController::class, 'import'])->name('inventory.import');
    Route::get('/admin/notifications', [InventoryController::class, 'getNotifications'])->name('admin.notifications');
    Route::post('/admin/notifications/mark-read', [InventoryController::class, 'markNotificationsRead'])->name('admin.notifications.mark_read');
    Route::get('inventory/shop', [InventoryController::class, 'shop'])->name('inventory.shop');
    Route::get('inventory/shop-data', [InventoryController::class, 'getShopData'])->name('inventory.shopData');
    Route::post('inventory/process-sale', [InventoryController::class, 'processSale'])->name('inventory.processSale');

    // Sales Routes
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::delete('/sales/{sale}', [SalesController::class, 'destroy'])->name('sales.destroy');
    Route::get('/sales/stats', [SalesController::class, 'stats'])->name('sales.stats');
    Route::get('/sales/export', [SalesController::class, 'export'])->name('sales.export');
    Route::get('/sales/{id}', [SalesController::class, 'show'])->name('sales.show');
    Route::get('/notifications', [SalesController::class, 'getNotifications'])->name('notifications.get');
    Route::post('/notifications/read/{id}', [SalesController::class, 'markAsRead'])->name('notifications.read');

    // Customer Routes
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('/admin/customers/filter', [CustomerController::class, 'filter'])->name('admin.customers.filter');
    Route::get('/notifications/customers', [CustomerController::class, 'getCustomerNotifications'])
     ->name('admin.notifications.customers');
    Route::post('/notifications/{id}/read', [CustomerController::class, 'markAsRead'])
     ->name('admin.notifications.markAsRead');

    // Vendor Routes
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
    Route::get('/vendors/{id}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::put('/vendors/{id}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::post('/notifications/mark-read', [VendorController::class, 'markNotificationsRead'])->name('notifications.markRead');
});

// Superadmin routes (protected by auth and role:super_admin middleware)
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {

    Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/revenue', [SuperDashboardController::class, 'getRevenueData'])->name('dashboard.revenue');
    Route::post('/store-admin', [SuperDashboardController::class, 'storeAdmin'])->name('admins.store');
    Route::get('/admin/{id}/edit', [SuperDashboardController::class, 'edit'])->name('admins.edit');
    Route::put('/admin/{id}', [SuperDashboardController::class, 'update'])->name('admins.update');
    Route::get('/superadmin/notifications', [SuperDashboardController::class, 'notifications'])
    ->name('superadmin.notifications.index');
    Route::delete('/admin/{id}', [SuperDashboardController::class, 'destroy'])->name('admins.destroy');
    Route::post('/superadmin/store-admin', [SuperDashboardController::class, 'storeAdmin'])
    ->name('superadmin.storeAdmin');
    Route::post('/superadmin/notifications/mark-read', [SuperDashboardController::class, 'markNotificationsRead'])
     ->name('superadmin.notifications.markRead');
    Route::get('/notifications/unread-count', [SuperDashboardController::class, 'getUnreadNotifications'])
        ->name('notifications.unreadCount');

    Route::get('/store/dashboard', [StoreController::class, 'index'])->name('store.dashboard');
    Route::post('/superadmin/store/add', [StoreController::class, 'store'])->name('superadmin.store.add');
    Route::get('/superadmin/store/fetch', [StoreController::class, 'fetchStores'])->name('superadmin.store.fetch');



    Route::get('/accounts', [AccountsController::class, 'index'])->name('accounts');
    Route::post('/accounts/store', [CustomerController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/edit/{id}', [CustomerController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/update/{id}', [CustomerController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/delete/{id}', [CustomerController::class, 'destroy'])->name('accounts.destroy');
    Route::post('/accounts/notifications/mark-read', [AccountsController::class, 'markNotificationsRead'])
        ->name('accounts.notifications.markRead');
     

    Route::get('/vendors', [AccountVendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors/store', [AccountVendorController::class, 'store'])->name('vendors.store');
    Route::get('/vendors/edit/{id}', [AccountVendorController::class, 'edit'])->name('vendors.edit');
    Route::put('/vendors/update/{id}', [AccountVendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/delete/{id}', [AccountVendorController::class, 'destroy'])->name('vendors.destroy');
    Route::post('/superadmin/notifications/mark-read', [AccountVendorController::class, 'markNotificationsRead'])->name('superadmin.notifications.markRead');

    Route::get('/staff', [AccountStaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [AccountStaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{id}/edit', [AccountStaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{id}', [AccountStaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [AccountStaffController::class, 'destroy'])->name('staff.destroy');
    Route::post('/superadmin/staff/notifications/mark-read', [AccountStaffController::class, 'markNotificationsRead'])->name('superadmin.staff.notifications.markRead');

    // Products Routes
    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/products/add', [ProductsController::class, 'add'])->name('products.add');
    Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/edit/{id}', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('/products/update/{id}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductsController::class, 'destroy'])->name('products.destroy');
    Route::get('/notifications/products', [ProductsController::class, 'productNotifications'])
    ->name('superadmin.notifications.products');
    Route::post('/notifications/products/mark-read', [ProductsController::class, 'markProductRead'])
    ->name('superadmin.notifications.products.markRead');
    Route::get('/products/search', [ProductsController::class, 'search'])->name('products.search');

    Route::get('/inventory', [superInventoryItemController::class, 'index'])->name('inventory');
    Route::post('/inventory/store', [superInventoryItemController::class, 'store'])->name('inventory.store');
    

    Route::get('/inventory', [superInventoryItemController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [superInventoryItemController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}/edit', [superInventoryItemController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{id}', [superInventoryItemController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{id}', [superInventoryItemController::class, 'destroy'])->name('inventory.destroy');
    Route::post('/inventory/notifications/mark-read', [SuperInventoryItemController::class, 'markInventoryNotificationsRead'])
     ->name('inventory.notifications.markRead');
    Route::get('inventory/shop', [SuperInventoryItemController::class, 'shop'])->name('inventory.shop');
    Route::get('inventory/shop-data', [SuperInventoryItemController::class, 'getShopData'])->name('inventory.shopData');
    Route::post('inventory/process-sale', [SuperInventoryItemController::class, 'processSale'])->name('inventory.processSale');
    Route::get('inventory/aboutus', [SuperInventoryItemController::class, 'aboutus'])->name('inventory.aboutus');
    Route::get('inventory/ourcollecttion', [SuperInventoryItemController::class, 'ourcollecttion'])->name('inventory.ourcollecttion');
    Route::get('inventory/contactus', [SuperInventoryItemController::class, 'contactus'])->name('inventory.contactus');
    Route::get('inventory/jewellary', [SuperInventoryItemController::class, 'jewellary'])->name('inventory.jewellary');
    Route::get('inventory/gems', [SuperInventoryItemController::class, 'gems'])->name('inventory.gems');
    Route::get('/jewellery-data', [SuperInventoryItemController::class, 'getJewelleryData'])->name('inventory.jewellery-data');
    Route::get('/superadmin/inventory/gems-data', [SuperInventoryItemController::class, 'getGemsData'])->name('inventory.gems-data');


        // ADD THESE NEW ROUTES:
    Route::get('/inventory/stock-summary', [superInventoryItemController::class, 'getStockSummary'])->name('inventory.stock-summary');
    Route::post('/inventory/{id}/stock-out', [superInventoryItemController::class, 'recordStockOut'])->name('inventory.stock-out');
    Route::post('/inventory/bulk-stock-out', [superInventoryItemController::class, 'bulkStockOut'])->name('inventory.bulk-stock-out');
    Route::get('/inventory/{id}/movements', [superInventoryItemController::class, 'getMovementHistory'])->name('inventory.movements');

    Route::get('/sales', [superSalesController::class, 'index'])->name('sales');
    Route::post('/sales/store', [superSalesController::class, 'store'])->name('sales.store');
    Route::delete('/sales/{sale}', [superSalesController::class, 'destroy'])->name('sales.destroy');
    Route::get('/sales/stats', [superSalesController::class, 'stats'])->name('sales.stats');
    Route::get('/sales/analysis', [superSalesController::class, 'salesAnalysis'])->name('sales.analysis');
    Route::get('/sales/{id}', [superSalesController::class, 'show'])->name('sales.show');
    Route::get('/sales/export', [superSalesController::class, 'export'])->name('sales.export');
    Route::get('/superadmin/sales/export', [SuperSalesController::class, 'export'])->name('superadmin.sales.export');
    Route::post('/process-payment', [superSalesController::class, 'processPayment'])->name('process-payment');
    Route::get('/notifications/sales', [superSalesController::class, 'getSalesNotifications']) ->name('superadmin.notifications.sales');
    Route::post('/notifications/sales/{id}/read', [superSalesController::class, 'markSaleAsRead'])->name('superadmin.notifications.sales.markAsRead');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/super/sales/monthly-revenue', [superSalesController::class, 'monthlyRevenue'])
     ->name('super.sales.monthlyRevenue');
     Route::get('/sales/performance', [SuperSalesController::class, 'getPerformance'])
        ->name('sales.performance');
     
    

    
     // Users Management Routes
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UsersController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/reset-password', [UsersController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('/recent-activities', [UsersController::class, 'recentActivities'])->name('recent.activities');
    Route::get('/activities', [UsersController::class, 'allActivities'])->name('activities.all');
    Route::get('/recent-activities/fetch', [UsersController::class, 'fetchRecentActivities'])
     ->name('recent.activities.fetch');
    Route::get('/notifications', [UsersController::class, 'getRecent'])->name('notifications.recent');
    Route::post('/notifications/mark-read', [UsersController::class, 'markAsRead'])->name('notifications.markRead');

    



    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/notifications', [AnalyticsController::class, 'getNotifications'])->name('analytics.notifications');
    Route::post('/analytics/mark-read', [AnalyticsController::class, 'markNotificationAsRead'])->name('analytics.mark-read');
    Route::post('/analytics/mark-all-read', [AnalyticsController::class, 'markAllAsRead'])->name('analytics.mark-all-read');

    

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/general', [SettingController::class, 'storeGeneral'])->name('settings.general.store'); 
    Route::post('/settings/gold', [SettingController::class, 'storeGold'])->name('settings.gold.store'); 
    Route::post('/settings/appearance', [SettingController::class, 'storeAppearance'])->name('settings.appearance.store');
    Route::get('/settings/show', [SettingController::class, 'show'])->name('settings.show');
    Route::get('/settings/apparence', [SettingController::class, 'apparence'])->name('settings.apparence');
    Route::get('/settings/goldrates', [SettingController::class, 'goldrates'])->name('settings.goldrates');
    Route::get('/notifications/unread', [SettingController::class, 'unread'])
             ->name('notifications.unread');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
    ->name('superadmin.notifications.markAllRead');

     Route::get('/admins', [AdminsController::class, 'index'])->name('admins.index');
    Route::get('/admins/create', [AdminsController::class, 'create'])->name('admins.create');
    Route::post('/admins/store', [AdminsController::class, 'store'])->name('admins.store');
    
});
