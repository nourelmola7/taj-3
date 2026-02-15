<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Custom Blade directives for roles
        Blade::if('admin', function () {
            return session('user_role') === 'admin';
        });

        Blade::if('manager', function () {
            return session('user_role') === 'site_manager';
        });
    }
}
