<?php

namespace App\Http\Controllers;

use App\Actions\GetCatalogAction;
use App\Http\Requests\CatalogRequest;
use Illuminate\Http\JsonResponse;
use Modules\Currency\Domain\Enums\CurrencyCode;

class CatalogController extends Controller
{
    public function __construct(
        private readonly GetCatalogAction $getCatalogAction,
    ) {}

    public function __invoke(CatalogRequest $request): JsonResponse
    {
        $currencyCode = CurrencyCode::from(strtoupper($request->route('currency')));

        $products = $this->getCatalogAction->handle($currencyCode);

        return response()->json([
            'data' => $products,
        ]);
    }
}
