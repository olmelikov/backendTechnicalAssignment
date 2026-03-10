<?php

namespace Modules\Currency\Domain;

use Modules\Currency\Infrastructure\NbuApiCurrencyRepository;

class CurrencyExchangeService
{
    private const string USD_CODE = 'USD';

    public function __construct(
        private readonly NbuApiCurrencyRepository $repository,
    ) {}

    /**
     * @return CurrencyRate[]
     */
    public function getRates(): array
    {
        return $this->repository->getAll();
    }

    public function findUsdRate(): CurrencyRate
    {
        foreach ($this->repository->getAll() as $currency) {
            if ($currency->currencyCode === self::USD_CODE) {
                return $currency;
            }
        }

        throw new \RuntimeException('USD rate not found in exchange rates');
    }
}
