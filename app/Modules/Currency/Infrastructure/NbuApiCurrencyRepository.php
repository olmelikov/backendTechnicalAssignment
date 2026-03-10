<?php

namespace Modules\Currency\Infrastructure;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Domain\CurrencyRate;

class NbuApiCurrencyRepository
{
    private const string API_URL = 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange';

    /**
     * @return CurrencyRate[]
     */
    public function getAll(): array
    {
        $response = Http::get(self::API_URL, ['json' => '']);

        return array_map(
            fn (array $item) => new CurrencyRate(
                name: $item['txt'],
                rate: (float) $item['rate'],
                currencyCode: $item['cc'],
                exchangeDate: $item['exchangedate'],
            ),
            $response->json(),
        );
    }
}
