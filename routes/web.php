<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StationController;
use Illuminate\Support\Facades\Route;

// Intro / Role Selection
Route::get('/', function () {
    return view('intro');
})->name('intro');

// Global Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// CUSTOMER PORTAL
Route::prefix('customer')->name('customer.')->group(function () {
    // Guest Auth Routes
    Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'customerLogin'])->name('login.post');
    Route::get('/signup', [AuthController::class, 'showCustomerSignup'])->name('signup');
    Route::post('/signup', [AuthController::class, 'customerSignup'])->name('signup.post');

    // Protected Customer Routes
    Route::middleware('role:customer')->group(function () {
        Route::get('/discover', [CustomerController::class, 'discover'])->name('discover');
        Route::get('/order', [CustomerController::class, 'showOrder'])->name('order');
        Route::post('/order', [CustomerController::class, 'placeOrder'])->name('order.store');
        Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}/cancel', [CustomerController::class, 'cancelOrder'])->name('orders.cancel');
        Route::get('/tracking', [CustomerController::class, 'tracking'])->name('tracking');
        Route::get('/saved', [CustomerController::class, 'saved'])->name('saved');
        Route::post('/saved/{station}/toggle', [CustomerController::class, 'toggleSaved'])->name('saved.toggle');
        Route::get('/messages', [CustomerController::class, 'messages'])->name('messages');
        Route::post('/messages', [CustomerController::class, 'sendMessage'])->name('messages.send');

        Route::get('/account', [CustomerController::class, 'account'])->name('account');
        Route::put('/account/profile', [CustomerController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/password', [CustomerController::class, 'updatePassword'])->name('account.password');
        Route::post('/account/addresses', [CustomerController::class, 'storeAddress'])->name('addresses.store');
        Route::put('/account/addresses/{address}', [CustomerController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('/account/addresses/{address}', [CustomerController::class, 'destroyAddress'])->name('addresses.destroy');
    });
});

// WATER STATION PORTAL
Route::prefix('station')->name('station.')->group(function () {
    // Station Login & 4-step Registration
    Route::get('/login', [AuthController::class, 'showStationLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'stationLogin'])->name('login.post');

    Route::prefix('register')->name('register.')->group(function () {
        Route::get('/welcome', [StationController::class, 'registerWelcome'])->name('welcome');
        Route::get('/basic-info', [StationController::class, 'registerBasicInfo'])->name('basic-info');
        Route::post('/basic-info', [StationController::class, 'storeBasicInfo'])->name('basic-info.post');
        Route::get('/business-details', [StationController::class, 'registerBusinessDetails'])->name('business-details');
        Route::post('/business-details', [StationController::class, 'storeBusinessDetails'])->name('business-details.post');
        Route::get('/documents', [StationController::class, 'registerDocuments'])->name('documents');
        Route::post('/documents', [StationController::class, 'storeDocuments'])->name('documents.post');
        Route::get('/submitted', [StationController::class, 'registerSubmitted'])->name('submitted');
    });

    // Protected Station Routes
    Route::middleware('role:station')->group(function () {
        Route::get('/dashboard', [StationController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [StationController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}/status', [StationController::class, 'updateOrderStatus'])->name('orders.status');

        Route::get('/products', [StationController::class, 'products'])->name('products');
        Route::post('/products', [StationController::class, 'storeProduct'])->name('products.store');
        Route::put('/products/{product}', [StationController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [StationController::class, 'destroyProduct'])->name('products.destroy');

        Route::get('/profile', [StationController::class, 'profile'])->name('profile');
        Route::put('/profile', [StationController::class, 'updateProfile'])->name('profile.update');
        Route::get('/earnings', [StationController::class, 'earnings'])->name('earnings');
        Route::get('/messages', [StationController::class, 'messages'])->name('messages');
        Route::post('/messages', [StationController::class, 'sendMessage'])->name('messages.send');
        Route::get('/notifications', [StationController::class, 'notifications'])->name('notifications');
        Route::get('/settings', [StationController::class, 'settings'])->name('settings');
        Route::get('/account', [StationController::class, 'account'])->name('account');
        Route::put('/account', [StationController::class, 'updateAccount'])->name('account.update');
    });
});

// PLATFORM ADMIN PORTAL
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('login.post');

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/stations', [AdminController::class, 'stations'])->name('stations');
        Route::post('/stations', [AdminController::class, 'storeStation'])->name('stations.store');
        Route::put('/stations/{station}', [AdminController::class, 'updateStation'])->name('stations.update');
        Route::patch('/stations/{station}/approve', [AdminController::class, 'approveStation'])->name('stations.approve');
        Route::delete('/stations/{station}', [AdminController::class, 'destroyStation'])->name('stations.destroy');

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
        Route::delete('/orders/{order}', [AdminController::class, 'destroyOrder'])->name('orders.destroy');

        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::patch('/reports/{report}/status', [AdminController::class, 'updateReportStatus'])->name('reports.status');

        Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');

        Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
        Route::patch('/messages/{ticket}/status', [AdminController::class, 'updateTicketStatus'])->name('messages.status');

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::get('/account', [AdminController::class, 'account'])->name('account');
        Route::put('/account/password', [AdminController::class, 'updatePassword'])->name('account.password');
    });
});
