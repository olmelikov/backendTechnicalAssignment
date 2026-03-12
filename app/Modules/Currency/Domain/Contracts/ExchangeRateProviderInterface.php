<?php

namespace Modules\Currency\Domain\Contracts;

use Modules\Currency\Domain\CurrencyRate;

interface ExchangeRateProviderInterface
{
    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array;

    public function getRate(string $currencyCode): CurrencyRate;
}
