<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Redirect;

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
        Authenticate::redirectUsing(function () {
            return Redirect::to('/');
        });
    }
}
