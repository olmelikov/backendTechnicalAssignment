<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExchangeRateEurTest extends TestCase
{
    public function test_exchange_rate_eur_returns_successful_response(): void
    {
        Http::fake([
            'https://bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => 40.0, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
                ['r030' => 978, 'txt' => 'Євро', 'rate' => 50.0, 'cc' => 'EUR', 'exchangedate' => '02.03.2026'],
            ], 200),
        ]);

        $response = $this->getJson('/api/exchangeRate/EUR');

        $response->assertOk()
            ->assertJsonPath('data.currencyCode', 'EUR')
            ->assertJsonPath('data.exchangeDate', '02.03.2026');

        $this->assertEquals(50.0, $response->json('data.rate'));
    }
}
