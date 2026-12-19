<?php

namespace App\Providers;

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
        View::composer('*', function ($view) {
            $view->with('site', config('site'));
            $view->with('navServices', config('services_data'));
            $view->with('navAreas', config('areas_data'));
        });
    }
}
