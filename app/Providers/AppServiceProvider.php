<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Currency\Providers\CurrencyServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(CurrencyServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
