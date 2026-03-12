<?php

namespace Modules\Currency\Infrastructure\Providers;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Exceptions\ExchangeRateProviderException;

class NbuExchangeRateProvider implements ExchangeRateProviderInterface
{
    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array
    {
        try {
            $response = Http::timeout((int) config('currency.timeout_seconds', 5))
                ->get(config('currency.api_urls.nbu'), ['json' => ''])
                ->throw();
        } catch (\Throwable $exception) {
            throw new ExchangeRateProviderException(
                'Failed to fetch exchange rates from NBU provider.',
                previous: $exception,
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new ExchangeRateProviderException(
                'Invalid response from NBU exchange API.'
            );
        }

        return array_map(
            fn (array $item): CurrencyRate => $this->mapRate($item),
            $data
        );
    }

    public function getRate(string $currencyCode): CurrencyRate
    {
        foreach ($this->getAll() as $currencyRate) {
            if ($currencyRate->currencyCode === $currencyCode) {
                return $currencyRate;
            }
        }

        throw new ExchangeRateProviderException(
            sprintf('Exchange rate for %s not found in NBU rates.', $currencyCode)
        );
    }

    private function mapRate(array $item): CurrencyRate
    {
        if (! isset($item['txt'], $item['rate'], $item['cc'], $item['exchangedate'])) {
            throw new ExchangeRateProviderException(
                'Incomplete currency item received from NBU exchange API.'
            );
        }

        return new CurrencyRate(
            name: $item['txt'],
            rate: (float) $item['rate'],
            currencyCode: $item['cc'],
            exchangeDate: $item['exchangedate'],
        );
    }
}
