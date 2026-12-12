<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

// Public marketing landing page & language switching
Route::view('/', 'landing')->name('landing');
Route::post('locale', [LocaleController::class, 'update'])->name('locale.update');

// Public authentication routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.store');
});

// Protected application routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Products & Inventory
    Route::get('api/products/search', [ProductController::class, 'search'])->name('products.search');
    Route::resource('products', ProductController::class)->except('show');
    Route::get('products/{product}/movements', [StockMovementController::class, 'index'])
        ->name('products.movements.index');
    Route::post('products/{product}/movements', [StockMovementController::class, 'store'])
        ->name('products.movements.store');

    // Global Stock Movements
    Route::get('movements', [StockMovementController::class, 'all'])->name('movements.index');
    Route::post('movements', [StockMovementController::class, 'storeGlobal'])->name('movements.store');

    // Categories
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/inventory', [ReportController::class, 'exportInventoryCsv'])->name('reports.export.inventory');

    // Notifications
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Settings & Subscription
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::delete('settings/profile/avatar', [SettingsController::class, 'removeAvatar'])->name('settings.profile.avatar.remove');
    Route::put('settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription.index');

    // First-login Onboarding
    Route::post('onboarding/progress', [OnboardingController::class, 'updateProgress'])->name('onboarding.progress');
    Route::post('onboarding/replay', [OnboardingController::class, 'replay'])->name('onboarding.replay');
});
