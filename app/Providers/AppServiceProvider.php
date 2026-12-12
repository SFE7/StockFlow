<?php

namespace App\Providers;

use App\Models\SystemNotification;
use App\Services\NotificationService;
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
        View::composer('layouts.app', function ($view) {
            if (! Schema::hasTable('system_notifications')) {
                $view->with('navNotifications', collect())
                    ->with('unreadNotificationsCount', 0);

                return;
            }

            app(NotificationService::class)->syncCurrentInventoryAlerts();

            $notifications = SystemNotification::query()
                ->with('product')
                ->latest('created_at')
                ->limit(15)
                ->get();

            $unreadCount = SystemNotification::query()
                ->whereNull('read_at')
                ->count();

            $view->with('navNotifications', $notifications)
                ->with('unreadNotificationsCount', $unreadCount);
        });
    }
}
