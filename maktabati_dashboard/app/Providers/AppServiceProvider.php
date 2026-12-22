<?php

namespace App\Providers;

use App\Services\LibraryService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // one instance per request so every controller sees the same data
        $this->app->singleton(LibraryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // unread notifications badge in the top bar
        View::composer('layouts.app', function ($view) {
            $view->with('unreadCount', app(LibraryService::class)->unreadCount());
        });
    }
}
