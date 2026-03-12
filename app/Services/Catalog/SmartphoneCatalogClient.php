<?php

namespace App\Services\Catalog;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SmartphoneCatalogClient
{
    public function getSmartphones(int $limit): array
    {
        $response = Http::baseUrl(config('services.dummyjson.base_url'))
            ->timeout((int) config('services.dummyjson.timeout_seconds', 5))
            ->get('/products/category/smartphones', [
                'limit' => $limit,
            ])
            ->throw();

        $products = $response->json('products');

        if (! is_array($products)) {
            throw new RuntimeException('Invalid smartphones catalog response.');
        }

        return $products;
    }
}
