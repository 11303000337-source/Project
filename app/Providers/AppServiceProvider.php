<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Throwable;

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
        View::composer('layouts.app', function ($view) {
            try {
                $navCategories = DB::table('categories')
                    ->select('name', 'slug')
                    ->orderBy('name')
                    ->get();
            } catch (Throwable $e) {
                // If migrations are not applied yet, keep navbar render safe.
                $navCategories = collect();
            }

            $view->with('navCategories', $navCategories);
        });
    }
}
