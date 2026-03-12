<?php

namespace Tests\Unit;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Enums\CurrencyCode;
use Modules\Currency\Domain\Exceptions\ExchangeRateProviderException;
use PHPUnit\Framework\TestCase;

class CurrencyExchangeServiceTest extends TestCase
{
    private function createServiceWithRates(array $rates): CurrencyExchangeService
    {
        $provider = new class($rates) implements ExchangeRateProviderInterface {
            public function __construct(private array $rates) {}

            public function getAll(): array
            {
                return $this->rates;
            }

            public function getRate(string $currencyCode): CurrencyRate
            {
                foreach ($this->rates as $rate) {
                    if ($rate->currencyCode === $currencyCode) {
                        return $rate;
                    }
                }

                throw new ExchangeRateProviderException('Rate not found.');
            }
        };

        return new CurrencyExchangeService($provider);
    }

    public function test_convert_usd_to_usd(): void
    {
        $service = $this->createServiceWithRates([]);

        $converted = $service->convertUsdTo(CurrencyCode::USD, 100.0);

        $this->assertSame(100.0, $converted->originalPrice);
        $this->assertSame(100.0, $converted->convertedPrice);
        $this->assertSame('USD', $converted->fromCurrency);
        $this->assertSame('USD', $converted->toCurrency);
        $this->assertSame(1.0, $converted->rate);
    }

    public function test_convert_usd_to_uah(): void
    {
        $usdRate = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');
        $eurRate = new CurrencyRate('EUR', 50.0, 'EUR', '01.01.2026');

        $service = $this->createServiceWithRates([$usdRate, $eurRate]);

        $converted = $service->convertUsdTo(CurrencyCode::UAH, 100.0);

        $this->assertSame(100.0, $converted->originalPrice);
        $this->assertEquals(4000.0, $converted->convertedPrice);
        $this->assertSame('USD', $converted->fromCurrency);
        $this->assertSame('UAH', $converted->toCurrency);
        $this->assertEquals(40.0, $converted->rate);
    }

    public function test_convert_usd_to_eur(): void
    {
        $usdRate = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');
        $eurRate = new CurrencyRate('EUR', 50.0, 'EUR', '01.01.2026');

        $service = $this->createServiceWithRates([$usdRate, $eurRate]);

        $converted = $service->convertUsdTo(CurrencyCode::EUR, 100.0);

        $this->assertSame(100.0, $converted->originalPrice);
        $this->assertEquals(80.0, $converted->convertedPrice);
        $this->assertSame('USD', $converted->fromCurrency);
        $this->assertSame('EUR', $converted->toCurrency);
        $this->assertEquals(0.8, $converted->rate);
    }

    public function test_convert_usd_to_throws_when_rate_missing(): void
    {
        $usdRate = new CurrencyRate('USD', 40.0, 'USD', '01.01.2026');

        $service = $this->createServiceWithRates([$usdRate]);

        $this->expectException(ExchangeRateProviderException::class);
        $this->expectExceptionMessage('Rate not found.');

        $service->convertUsdTo(CurrencyCode::EUR, 100.0);
    }
}
