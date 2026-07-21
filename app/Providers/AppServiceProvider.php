<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('Admin.partials.topbar', function ($view) {
            $notifications = collect([]);
            if (Auth::guard('admin')->check()) {
                $notifications = Auth::guard('admin')->user()->unreadNotifications;
            }
            $view->with('notifications', $notifications);
        });
    }
}
