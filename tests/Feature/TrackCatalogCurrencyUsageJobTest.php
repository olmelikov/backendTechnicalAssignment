<?php

namespace Tests\Feature;

use App\Jobs\TrackCatalogCurrencyUsage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackCatalogCurrencyUsageJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_creates_usage_record(): void
    {
        $job = new TrackCatalogCurrencyUsage(
            'USD',
            now(),
        );

        $job->handle();

        $this->assertDatabaseHas('catalog_currency_usages', [
            'currency' => 'USD',
        ]);
    }
}
