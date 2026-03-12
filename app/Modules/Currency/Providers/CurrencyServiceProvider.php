<?php

namespace Modules\Currency\Providers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Infrastructure\Providers\CachedExchangeRateProvider;
use Modules\Currency\Infrastructure\Providers\FailoverExchangeRateProvider;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ExchangeRateProviderInterface::class, function (Application $app) {
            $primaryProvider = $this->resolveProvider(
                $app,
                config('currency.default')
            );

            $fallbackProvider = $this->resolveProvider(
                $app,
                config('currency.fallback')
            );

            $failoverProvider = new FailoverExchangeRateProvider(
                $primaryProvider,
                $fallbackProvider,
            );

            return new CachedExchangeRateProvider($failoverProvider);
        });

        $this->app->singleton(CurrencyExchangeService::class, function (Application $app) {
            return new CurrencyExchangeService(
                $app->make(ExchangeRateProviderInterface::class),
            );
        });

        $this->app->singleton(CurrencyExchangeFacade::class, function (Application $app) {
            return new CurrencyExchangeFacade(
                $app->make(CurrencyExchangeService::class),
            );
        });
    }

    private function resolveProvider(
        Application $app,
        ?string $providerName,
    ): ExchangeRateProviderInterface {
        $providers = config('currency.providers', []);
        $providerClass = $providers[$providerName] ?? null;

        if (! is_string($providerClass) || $providerClass === '') {
            throw new \RuntimeException(
                sprintf('Currency provider [%s] is not configured.', $providerName)
            );
        }

        $provider = $app->make($providerClass);

        if (! $provider instanceof ExchangeRateProviderInterface) {
            throw new \RuntimeException(
                sprintf(
                    'Currency provider [%s] must implement %s.',
                    $providerName,
                    ExchangeRateProviderInterface::class,
                )
            );
        }

        return $provider;
    }
}
