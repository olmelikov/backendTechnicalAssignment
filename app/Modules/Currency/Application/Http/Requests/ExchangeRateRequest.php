<?php

namespace Modules\Currency\Application\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Currency\Domain\Enums\CurrencyCode;

class ExchangeRateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'currency' => ['required', 'string', Rule::in(CurrencyCode::exchangeRateSupported())],
        ];
    }

    public function validationData(): array
    {
        return array_merge(parent::validationData(), [
            'currency' => strtolower($this->route('currency')),
        ]);
    }
}
