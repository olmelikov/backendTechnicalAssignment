<?php

namespace Modules\Currency\Infrastructure\Providers;

use Illuminate\Support\Facades\Cache;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;

class CachedExchangeRateProvider implements ExchangeRateProviderInterface
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $inner,
    ) {}

    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array
    {
        $cacheKey = $this->cacheKey();
        $ttlMinutes = (int) config('currency.cache_ttl_minutes', 10);

        return Cache::remember(
            $cacheKey,
            now()->addMinutes($ttlMinutes),
            fn () => $this->inner->getAll(),
        );
    }

    public function getRate(string $currencyCode): CurrencyRate
    {
        foreach ($this->getAll() as $currencyRate) {
            if ($currencyRate->currencyCode === $currencyCode) {
                return $currencyRate;
            }
        }

        throw new \RuntimeException(sprintf('Exchange rate for %s not found in cached rates', $currencyCode));
    }

    private function cacheKey(): string
    {
        return sprintf('currency:rates:%s', now()->format('Y-m-d'));
    }
}
