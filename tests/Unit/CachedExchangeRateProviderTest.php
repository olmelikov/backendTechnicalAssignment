<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Cache;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Infrastructure\Providers\CachedExchangeRateProvider;
use Tests\TestCase;

class CachedExchangeRateProviderTest extends TestCase
{
    public function test_returns_cached_rates_for_subsequent_calls_within_same_day(): void
    {
        Cache::flush();

        $rate1 = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');
        $rate2 = new CurrencyRate('USD', 41.0, 'USD', '01.01.2026');

        $inner = new class($rate1, $rate2) implements ExchangeRateProviderInterface {
            public int $calls = 0;

            public function __construct(
                private CurrencyRate $first,
                private CurrencyRate $second,
            ) {}

            public function getAll(): array
            {
                $this->calls++;

                return $this->calls === 1 ? [$this->first] : [$this->second];
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                return $this->getAll()[0];
            }
        };

        $provider = new CachedExchangeRateProvider($inner);

        $firstCall = $provider->getAll();
        $secondCall = $provider->getAll();

        $this->assertCount(1, $firstCall);
        $this->assertCount(1, $secondCall);
        $this->assertSame(40.0, $firstCall[0]->rate);
        $this->assertSame(40.0, $secondCall[0]->rate);
        $this->assertSame(1, $inner->calls);
    }

    public function test_new_day_uses_new_cache_key(): void
    {
        Cache::flush();

        $rateDay1 = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');
        $rateDay2 = new CurrencyRate('USD', 41.0, 'USD', '02.01.2026');

        $inner = new class($rateDay1, $rateDay2) implements ExchangeRateProviderInterface {
            public int $calls = 0;

            public function __construct(
                private CurrencyRate $first,
                private CurrencyRate $second,
            ) {}

            public function getAll(): array
            {
                $this->calls++;

                return $this->calls === 1 ? [$this->first] : [$this->second];
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                return $this->getAll()[0];
            }
        };

        $provider = new CachedExchangeRateProvider($inner);

        $this->travelTo('2026-01-01 10:00:00');
        $day1 = $provider->getAll();
        $this->assertSame(40.0, $day1[0]->rate);

        $this->travelTo('2026-01-02 10:00:00');
        $day2 = $provider->getAll();
        $this->assertSame(41.0, $day2[0]->rate);

        $this->assertSame(2, $inner->calls);

        $this->travelBack();
    }

    public function test_get_rate_uses_cached_rates(): void
    {
        Cache::flush();

        $rate1 = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');
        $rate2 = new CurrencyRate('USD', 41.0, 'USD', '01.01.2026');

        $inner = new class($rate1, $rate2) implements ExchangeRateProviderInterface {
            public int $calls = 0;

            public function __construct(
                private CurrencyRate $first,
                private CurrencyRate $second,
            ) {}

            public function getAll(): array
            {
                $this->calls++;

                return $this->calls === 1 ? [$this->first] : [$this->second];
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                return $this->getAll()[0];
            }
        };

        $provider = new CachedExchangeRateProvider($inner);

        $first = $provider->getRate('USD');
        $second = $provider->getRate('USD');

        $this->assertSame(40.0, $first->rate);
        $this->assertSame(40.0, $second->rate);
        $this->assertSame(1, $inner->calls);
    }
}
