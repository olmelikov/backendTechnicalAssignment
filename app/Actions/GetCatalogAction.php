<?php

namespace App\Actions;

use App\Jobs\TrackCatalogCurrencyUsage;
use App\Services\Catalog\SmartphoneCatalogClient;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Domain\Enums\CurrencyCode;

class GetCatalogAction
{
    private const DEFAULT_LIMIT = 5;

    public function __construct(
        private readonly CurrencyExchangeFacade $currencyExchange,
        private readonly SmartphoneCatalogClient $catalogClient,
    ) {}

    public function handle(CurrencyCode $currencyCode): array
    {
        TrackCatalogCurrencyUsage::dispatch($currencyCode->value, now()->toIso8601String());

        $products = $this->catalogClient->getSmartphones(self::DEFAULT_LIMIT);

        return collect($products)
            ->map(function (array $product) use ($currencyCode) {
                $convertedPrice = $this->currencyExchange->convertFromUsdTo(
                    $currencyCode,
                    (float) $product['price'],
                );

                return [
                    'id' => $product['id'],
                    'title' => $product['title'],
                    'price' => $convertedPrice->convertedPrice,
                    'rating' => $product['rating'],
                    'thumbnail' => $product['thumbnail'],
                ];
            })
            ->values()
            ->all();
    }
}
