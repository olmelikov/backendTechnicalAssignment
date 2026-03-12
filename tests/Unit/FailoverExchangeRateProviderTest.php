<?php

namespace Tests\Unit;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Exceptions\ExchangeRateProviderException;
use Modules\Currency\Infrastructure\Providers\FailoverExchangeRateProvider;
use Tests\TestCase;

class FailoverExchangeRateProviderTest extends TestCase
{
    public function test_primary_success(): void
    {
        $rate = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');

        $primary = new class($rate) implements ExchangeRateProviderInterface {
            public function __construct(private CurrencyRate $rate) {}

            public function getAll(): array
            {
                return [$this->rate];
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                return $this->rate;
            }
        };

        $fallback = new class($this) implements ExchangeRateProviderInterface {
            public function __construct(private TestCase $testCase) {}

            public function getAll(): array
            {
                $this->testCase->fail('Fallback should not be called.');
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                $this->testCase->fail('Fallback should not be called.');
            }
        };

        $provider = new FailoverExchangeRateProvider($primary, $fallback);

        $all = $provider->getAll();
        $this->assertCount(1, $all);
        $this->assertSame($rate, $all[0]);

        $single = $provider->getRate('USD');
        $this->assertSame($rate, $single);
    }

    public function test_primary_provider_exception_uses_fallback(): void
    {
        $fallbackRate = new CurrencyRate('USD', 41.0, 'USD', '01.01.2026');

        $primary = new class implements ExchangeRateProviderInterface {
            public function getAll(): array
            {
                throw new ExchangeRateProviderException('Primary failed.');
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                throw new ExchangeRateProviderException('Primary failed.');
            }
        };

        $fallback = new class($fallbackRate) implements ExchangeRateProviderInterface {
            public function __construct(private CurrencyRate $rate) {}

            public function getAll(): array
            {
                return [$this->rate];
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                return $this->rate;
            }
        };

        $provider = new FailoverExchangeRateProvider($primary, $fallback);

        $all = $provider->getAll();
        $this->assertCount(1, $all);
        $this->assertSame($fallbackRate, $all[0]);

        $single = $provider->getRate('USD');
        $this->assertSame($fallbackRate, $single);
    }

    public function test_unexpected_exception_is_not_swallowed(): void
    {
        $primary = new class implements ExchangeRateProviderInterface {
            public function getAll(): array
            {
                throw new \RuntimeException('Unexpected failure.');
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                throw new \RuntimeException('Unexpected failure.');
            }
        };

        $fallback = new class($this) implements ExchangeRateProviderInterface {
            public function __construct(private TestCase $testCase) {}

            public function getAll(): array
            {
                $this->testCase->fail('Fallback should not be called for unexpected exceptions.');
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                $this->testCase->fail('Fallback should not be called for unexpected exceptions.');
            }
        };

        $provider = new FailoverExchangeRateProvider($primary, $fallback);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unexpected failure.');

        $provider->getAll();
    }
}
