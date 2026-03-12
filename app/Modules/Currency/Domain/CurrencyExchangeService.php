<?php

namespace Modules\Currency\Domain;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\Enums\CurrencyCode;

class CurrencyExchangeService
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $provider,
    ) {}

    /**
     * @return CurrencyRate[]
     */
    public function getRates(): array
    {
        return $this->provider->getAll();
    }

    public function getRate(CurrencyCode $currency): CurrencyRate
    {
        return $this->provider->getRate($currency->value);
    }

    public function convertUsdTo(CurrencyCode $target, float $usdPrice): ConvertedPrice
    {
        if ($target === CurrencyCode::USD) {
            return new ConvertedPrice(
                originalPrice: $usdPrice,
                convertedPrice: round($usdPrice, 2),
                fromCurrency: CurrencyCode::USD->value,
                toCurrency: CurrencyCode::USD->value,
                rate: 1.0,
            );
        }

        $usdToUahRate = $this->getRate(CurrencyCode::USD)->rate;
        $uahPrice = $usdPrice * $usdToUahRate;

        $targetToUahRate = $target === CurrencyCode::UAH
            ? 1.0
            : $this->getRate($target)->rate;

        $convertedPrice = $uahPrice / $targetToUahRate;
        $effectiveRate = $usdToUahRate / $targetToUahRate;

        return new ConvertedPrice(
            originalPrice: $usdPrice,
            convertedPrice: round($convertedPrice, 2),
            fromCurrency: CurrencyCode::USD->value,
            toCurrency: $target->value,
            rate: $effectiveRate,
        );
    }
}
