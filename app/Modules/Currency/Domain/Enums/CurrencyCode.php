<?php

namespace Modules\Currency\Domain\Enums;

enum CurrencyCode: string
{
    case USD = 'USD';
    case UAH = 'UAH';
    case EUR = 'EUR';

    public static function catalogSupported(): array
    {
        return [
            strtolower(self::USD->value),
            strtolower(self::UAH->value),
            strtolower(self::EUR->value),
        ];
    }

    public static function exchangeRateSupported(): array
    {
        return [
            strtolower(self::USD->value),
            strtolower(self::EUR->value),
        ];
    }
}
