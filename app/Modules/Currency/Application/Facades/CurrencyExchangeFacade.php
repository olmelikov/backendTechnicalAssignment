<?php

namespace Modules\Currency\Application\Facades;

use Modules\Currency\Domain\ConvertedPrice;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Enums\CurrencyCode;

class CurrencyExchangeFacade
{
    public function __construct(
        private readonly CurrencyExchangeService $service,
    ) {}

    public function getRate(CurrencyCode $currency): CurrencyRate
    {
        return $this->service->getRate($currency);
    }

    public function convertFromUsdTo(CurrencyCode $currency, float $price): ConvertedPrice
    {
        return $this->service->convertUsdTo($currency, $price);
    }
}
