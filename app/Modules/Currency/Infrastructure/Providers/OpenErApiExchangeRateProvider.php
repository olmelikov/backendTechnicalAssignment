<?php

namespace Modules\Currency\Infrastructure\Providers;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Domain\Exceptions\ExchangeRateProviderException;

class OpenErApiExchangeRateProvider implements ExchangeRateProviderInterface
{
    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array
    {
        try {
            $response = Http::timeout((int) config('currency.timeout_seconds', 5))
                ->get(config('currency.api_urls.open_er_api'))
                ->throw();
        } catch (\Throwable $exception) {
            throw new ExchangeRateProviderException(
                'Failed to fetch exchange rates from Open ER API provider.',
                previous: $exception,
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new ExchangeRateProviderException(
                'Invalid response from Open ER API.'
            );
        }

        if (($data['result'] ?? null) !== 'success') {
            throw new ExchangeRateProviderException(
                'Open ER API returned unsuccessful result.'
            );
        }

        $rates = $data['rates'] ?? null;

        if (! is_array($rates)) {
            throw new ExchangeRateProviderException(
                'Invalid rates structure from Open ER API.'
            );
        }

        $date = $data['time_last_update_utc'] ?? null;

        $exchangeDate = $date
            ? date('d.m.Y', strtotime($date))
            : now()->format('d.m.Y');

        $currencies = [];

        foreach ($rates as $code => $rate) {
            if (! is_string($code) || ! is_numeric($rate) || (float) $rate <= 0) {
                continue;
            }

            // API base is UAH, so rates are returned as "target currency per 1 UAH".
            // We invert them to normalize all providers to "1 unit of currency in UAH".
            $currencies[] = new CurrencyRate(
                name: $code,
                rate: 1 / (float) $rate,
                currencyCode: $code,
                exchangeDate: $exchangeDate,
            );
        }

        return $currencies;
    }

    public function getRate(string $currencyCode): CurrencyRate
    {
        foreach ($this->getAll() as $currencyRate) {
            if ($currencyRate->currencyCode === $currencyCode) {
                return $currencyRate;
            }
        }

        throw new ExchangeRateProviderException(
            sprintf('Exchange rate for %s not found in Open ER API rates.', $currencyCode)
        );
    }
}
