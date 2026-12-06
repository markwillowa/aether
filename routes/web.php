<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Checkout\PayPalCheckoutController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ThemeMarketplaceController;
use App\Http\Controllers\Webhooks\PayPalWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Theme Marketplace & Secure Downloads
Route::get('/themes', [ThemeMarketplaceController::class, 'index'])->name('themes.index');
Route::get('/themes/{theme:slug}', [ThemeMarketplaceController::class, 'show'])->name('themes.show');
Route::get('/themes/{theme:slug}/download', [ThemeMarketplaceController::class, 'download'])->name('themes.download');

// Customer Authentication & Password Recovery
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');

    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Customer Dashboard & PayPal Checkout
Route::middleware('auth')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');

    Route::post('/checkout/{theme:slug}/paypal', [PayPalCheckoutController::class, 'create'])->name('checkout.paypal.create');
    Route::get('/checkout/paypal/return', [PayPalCheckoutController::class, 'return'])->name('checkout.paypal.return');
    Route::get('/checkout/paypal/cancel', [PayPalCheckoutController::class, 'cancel'])->name('checkout.paypal.cancel');
});

// PayPal Webhook (CSRF-exempt in bootstrap/app.php, verified via PayPal signature API)
Route::post('/webhooks/paypal', [PayPalWebhookController::class, 'handle'])->name('webhooks.paypal');

// Admin Panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/content', [SiteContentController::class, 'edit'])->name('content.edit');
        Route::put('/content', [SiteContentController::class, 'update'])->name('content.update');

        Route::resource('features', FeatureController::class)->except(['show']);
        Route::resource('themes', ThemeController::class)->except(['show']);

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/licenses/{license}/toggle', [AdminOrderController::class, 'toggleLicense'])->name('licenses.toggle');

        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    });
});
