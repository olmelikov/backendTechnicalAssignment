<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CurrencyExchangeFacade $currencyExchange,
    ) {}

    public function __invoke(CatalogRequest $request): JsonResponse
    {
        $currency = $request->route('currency');
        $response = Http::get('https://dummyjson.com/products/category/smartphones', [
            'limit' => 5,
        ]);

        $products = collect($response->json('products'))->map(function (array $product) use ($currency) {
            $price = $product['price'];

            if (strtoupper($currency) === 'UAH') {
                $converted = $this->currencyExchange->convertFromUsdToUah((int) $price);
                $price = $converted->convertedPrice;
            }

            return [
                'id'        => $product['id'],
                'title'     => $product['title'],
                'price'     => $price,
                'rating'    => $product['rating'],
                'thumbnail' => $product['thumbnail'],
            ];
        });

        return response()->json(['data' => $products]);
    }
}
