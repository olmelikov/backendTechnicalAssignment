<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Currency\Domain\Enums\CurrencyCode;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CatalogRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'currency' => ['required', 'string', Rule::in(CurrencyCode::catalogSupported())],
        ];
    }

    public function validationData(): array
    {
        return array_merge(parent::validationData(), [
            'currency' => strtolower($this->route('currency')),
        ]);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new NotFoundHttpException();
    }
}
