<?php

namespace Modules\Currency\Application\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Application\Http\Requests\ExchangeRateRequest;
use Modules\Currency\Domain\Enums\CurrencyCode;

class ExchangeRateController extends Controller
{
    public function __construct(
        private readonly CurrencyExchangeFacade $currencyExchange,
    ) {}

    public function __invoke(ExchangeRateRequest $request): JsonResponse
    {
        $currencyCode = CurrencyCode::from(strtoupper($request->route('currency')));

        $rate = $this->currencyExchange->getRate($currencyCode);

        return response()->json([
            'data' => [
                'currencyCode' => $rate->currencyCode,
                'rate' => $rate->rate,
                'exchangeDate' => $rate->exchangeDate,
            ],
        ]);
    }
}
