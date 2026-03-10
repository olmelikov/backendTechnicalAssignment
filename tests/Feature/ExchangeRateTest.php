<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExchangeRateTest extends TestCase
{
    private function fakeNbuApi(float $usdRate = 43.0996): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => $usdRate, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
                ['r030' => 978, 'txt' => 'Євро', 'rate' => 50.8661, 'cc' => 'EUR', 'exchangedate' => '02.03.2026'],
            ]),
        ]);
    }

    public function test_exchange_rate_usd_returns_successful_response(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertStatus(200);
    }

    public function test_exchange_rate_usd_returns_correct_json_structure(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertJsonStructure([
            'data' => ['currencyCode', 'rate', 'exchangeDate'],
        ]);
    }

    public function test_exchange_rate_usd_returns_correct_rate_value(): void
    {
        $this->fakeNbuApi(usdRate: 41.5);

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertJson([
            'data' => [
                'currencyCode' => 'USD',
                'rate' => 41.5,
                'exchangeDate' => '02.03.2026',
            ],
        ]);
    }

    public function test_exchange_rate_endpoint_does_not_require_authentication(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_exchange_rate_endpoint_rejects_non_get_methods(): void
    {
        $this->postJson('/api/exchangeRate/USD')->assertStatus(405);
        $this->putJson('/api/exchangeRate/USD')->assertStatus(405);
        $this->deleteJson('/api/exchangeRate/USD')->assertStatus(405);
    }
}
