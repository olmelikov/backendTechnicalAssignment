<?php

namespace Tests\Feature;

use App\Jobs\TrackCatalogCurrencyUsage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CatalogUsageTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_request_dispatches_usage_tracking_job(): void
    {
        Queue::fake();

        Http::fake([
            'https://dummyjson.com/products/category/smartphones*' => Http::response([
                'products' => [
                    [
                        'id' => 1,
                        'title' => 'iPhone 13',
                        'price' => 1000,
                        'rating' => 4.5,
                        'thumbnail' => 'https://example.com/iphone.jpg',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/catalog/usd');

        $response->assertOk();

        Queue::assertPushed(TrackCatalogCurrencyUsage::class, function (TrackCatalogCurrencyUsage $job) {
            return $job->currency === 'USD';
        });
    }
}
