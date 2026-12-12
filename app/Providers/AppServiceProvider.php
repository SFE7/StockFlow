<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Policies\CategoryPolicy;
use App\Policies\ProductPolicy;
use App\Policies\StockMovementPolicy;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(StockMovement::class, StockMovementPolicy::class);

        View::composer('layouts.app', function ($view) {
            $user = Auth::user();

            if (! $user || ! Schema::hasTable('system_notifications')) {
                $view->with('navNotifications', collect())
                    ->with('unreadNotificationsCount', 0);

                return;
            }

            app(NotificationService::class)->syncCurrentInventoryAlertsForUser($user);

            $notifications = $user->systemNotifications()
                ->with('product')
                ->latest('created_at')
                ->limit(15)
                ->get();

            $unreadCount = $user->systemNotifications()
                ->whereNull('read_at')
                ->count();

            $view->with('navNotifications', $notifications)
                ->with('unreadNotificationsCount', $unreadCount);
        });
    }
}
