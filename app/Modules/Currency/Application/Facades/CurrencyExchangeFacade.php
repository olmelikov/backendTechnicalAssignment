<?php

namespace Modules\Currency\Application\Facades;

use Modules\Currency\Domain\ConvertedPrice;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Domain\CurrencyRate;

class CurrencyExchangeFacade
{
    private const string USD_CODE = 'USD';
    private const string UAH_CODE = 'UAH';

    public function __construct(
        private readonly CurrencyExchangeService $service,
    ) {}

    public function getUsdRate(): CurrencyRate
    {
        return $this->service->findUsdRate();
    }

    public function convertFromUsdToUah(int $price): ConvertedPrice
    {
        $usdRate = $this->service->findUsdRate();

        $convertedPrice = $price * $usdRate->rate;

        return new ConvertedPrice(
            originalPrice: $price,
            convertedPrice: round($convertedPrice, 2),
            fromCurrency: self::USD_CODE,
            toCurrency: self::UAH_CODE,
            rate: $usdRate->rate,
        );
    }
}
