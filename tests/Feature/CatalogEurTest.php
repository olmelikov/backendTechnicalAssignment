<?php

namespace Tests\Feature;

use App\Jobs\TrackCatalogCurrencyUsage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CatalogEurTest extends TestCase
{
    public function test_catalog_eur_returns_converted_price(): void
    {
        Queue::fake();

        Http::fake([
            'https://dummyjson.com/*' => Http::response([
                'products' => [
                    [
                        'id' => 1,
                        'title' => 'iPhone 5s',
                        'description' => 'A classic smartphone.',
                        'category' => 'smartphones',
                        'price' => 200.0,
                        'rating' => 2.83,
                        'brand' => 'Apple',
                        'thumbnail' => 'https://cdn.dummyjson.com/product-images/smartphones/iphone-5s/thumbnail.webp',
                    ],
                ],
                'total' => 1,
                'skip' => 0,
                'limit' => 5,
            ], 200),

            'https://bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => 40.0, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
                ['r030' => 978, 'txt' => 'Євро', 'rate' => 50.0, 'cc' => 'EUR', 'exchangedate' => '02.03.2026'],
            ], 200),
        ]);

        $response = $this->getJson('/api/catalog/eur');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', 1)
            ->assertJsonPath('data.0.title', 'iPhone 5s');

        $this->assertEquals(160.0, $response->json('data.0.price'));

        Queue::assertPushed(TrackCatalogCurrencyUsage::class, function (TrackCatalogCurrencyUsage $job) {
            return $job->currency === 'EUR';
        });
    }
}
