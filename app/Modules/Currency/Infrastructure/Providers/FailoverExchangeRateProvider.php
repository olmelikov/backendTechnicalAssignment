<?php

namespace Modules\Currency\Infrastructure\Providers;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Exceptions\ExchangeRateProviderException;

class FailoverExchangeRateProvider implements ExchangeRateProviderInterface
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $primary,
        private readonly ExchangeRateProviderInterface $fallback,
    ) {}

    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array
    {
        try {
            return $this->primary->getAll();
        } catch (ExchangeRateProviderException) {
            return $this->fallback->getAll();
        }
    }

    public function getRate(string $currencyCode): CurrencyRate
    {
        try {
            return $this->primary->getRate($currencyCode);
        } catch (ExchangeRateProviderException) {
            return $this->fallback->getRate($currencyCode);
        }
    }
}
