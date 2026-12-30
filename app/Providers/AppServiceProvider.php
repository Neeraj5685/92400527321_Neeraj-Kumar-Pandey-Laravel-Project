<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['layouts.guest', 'pages.about'], function ($view) {
            try {
                if (Schema::hasTable('users')) {
                    $admin = User::where('role', 'admin')->first();
                    $view->with('adminContact', $admin);
                }
            } catch (\Throwable $e) {
                // Ignore fallback during cli commands if database is temporarily offline
            }
        });
    }
}
