<?php

namespace App\Jobs;

use App\Models\CatalogCurrencyUsage;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TrackCatalogCurrencyUsage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $currency,
        public readonly string $requestedAt,
    ) {}

    public function handle(): void
    {
        CatalogCurrencyUsage::create([
            'currency' => $this->currency,
            'requested_at' => CarbonImmutable::parse($this->requestedAt),
        ]);
    }
}
