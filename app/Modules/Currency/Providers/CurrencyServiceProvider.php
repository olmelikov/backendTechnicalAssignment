<?php

namespace Modules\Currency\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Infrastructure\NbuApiCurrencyRepository;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CurrencyExchangeService::class, function ($app) {
            return new CurrencyExchangeService(
                $app->make(NbuApiCurrencyRepository::class),
            );
        });

        $this->app->singleton(CurrencyExchangeFacade::class, function ($app) {
            return new CurrencyExchangeFacade(
                $app->make(CurrencyExchangeService::class),
            );
        });
    }
}
