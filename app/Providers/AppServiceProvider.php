<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class, fn () => new CartService);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.admin'], function ($view) {
            $view->with('navCategories', Category::roots()->with('children')->get());
        });
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(CartService::class)->itemCount());
        });
    }
}
