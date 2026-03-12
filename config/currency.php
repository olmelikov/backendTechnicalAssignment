<?php

return [
    'default' => env('CURRENCY_PROVIDER', 'nbu'),
    'fallback' => env('CURRENCY_FALLBACK_PROVIDER', 'open_er_api'),

    'providers' => [
        'nbu' => \Modules\Currency\Infrastructure\Providers\NbuExchangeRateProvider::class,
        'open_er_api' => \Modules\Currency\Infrastructure\Providers\OpenErApiExchangeRateProvider::class,
    ],

    'api_urls' => [
        'nbu' => env(
            'CURRENCY_NBU_API_URL',
            'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange'
        ),

        'open_er_api' => env(
            'CURRENCY_OPEN_ER_API_URL',
            'https://open.er-api.com/v6/latest/UAH'
        ),
    ],

    'cache_ttl_minutes' => env('CURRENCY_CACHE_TTL_MINUTES', 10),
    'timeout_seconds' => env('CURRENCY_TIMEOUT_SECONDS', 5),
];
