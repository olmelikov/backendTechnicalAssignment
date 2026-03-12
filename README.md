# Smartphone Catalog API

A Laravel 12 backend application that serves a smartphone product catalog with real-time currency conversion (USD, UAH, EUR) using exchange-rate providers (NBU as primary, Open ER API as fallback) with caching.

## Features

- Browse smartphone catalog sourced from [DummyJSON](https://dummyjson.com/)
- View prices in USD (original) or UAH/EUR (converted via exchange-rate providers)
- Retrieve the current USD/UAH and EUR/UAH exchange rates
- Modular domain-driven architecture for the Currency module with pluggable providers

## Tech Stack

- **PHP** ^8.2
- **Laravel** 12
- **PHPUnit** 11 for testing
- **Docker** via Laravel Sail (PHP 8.5, MySQL 8.4, Redis, Memcached)

## API Endpoints

### `GET /api/catalog/{currency}`

Returns a list of smartphones with prices in the requested currency.

| Parameter  | Type   | Allowed Values | Description                          |
|------------|--------|----------------|--------------------------------------|
| `currency` | string | `usd`, `uah`, `eur` | Currency for product prices          |

**Response (200):**

```json
{
  "data": [
    {
      "id": 1,
      "title": "iPhone 5s",
      "price": 199.99,
      "rating": 2.83,
      "thumbnail": "https://cdn.dummyjson.com/..."
    }
  ]
}
```

Unsupported currencies return **404**.

### `GET /api/exchangeRate/{currency}`

Returns the current exchange rate of the given currency to UAH (currently supports `USD` and `EUR`).

**Response (200):**

```json
{
  "data": {
    "currencyCode": "USD",
    "rate": 43.0996,
    "exchangeDate": "02.03.2026"
  }
}
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── CatalogController.php            # Smartphone catalog endpoint
│   └── Requests/
│       └── CatalogRequest.php                  # Validates currency parameter
├── Jobs/
│   └── TrackCatalogCurrencyUsage.php           # Tracks catalog usage in background
├── Models/
│   └── CatalogCurrencyUsage.php                # Catalog currency usage entries
└── Modules/
    └── Currency/
        ├── Application/
        │   ├── Facades/
        │   │   └── CurrencyExchangeFacade.php        # Entry point for currency operations
        │   └── Http/
        │       ├── Controllers/
        │       │   └── ExchangeRateController.php
        │       └── Requests/
        │           └── ExchangeRateRequest.php
        ├── Domain/
        │   ├── Contracts/
        │   │   └── ExchangeRateProviderInterface.php # Abstraction for rate providers
        │   ├── Enums/
        │   │   └── CurrencyCode.php                  # Supported currency codes
        │   ├── ConvertedPrice.php                    # DTO for converted price data
        │   ├── CurrencyExchangeService.php           # Core exchange logic
        │   └── CurrencyRate.php                      # DTO for rate data
        ├── Infrastructure/
        │   └── Providers/
        │       ├── NbuExchangeRateProvider.php       # NBU API integration (primary)
        │       ├── OpenErApiExchangeRateProvider.php # Open ER API integration (fallback)
        │       ├── FailoverExchangeRateProvider.php  # Primary + fallback composition
        │       └── CachedExchangeRateProvider.php    # Caching decorator
        └── Providers/
            └── CurrencyServiceProvider.php           # DI bindings
```

## Getting Started

### Prerequisites

- PHP 8.2+ (or Docker)
- Composer
- Node.js & npm

### Quick Setup

```bash
composer setup
```

This runs `composer install`, copies `.env.example` to `.env`, generates the app key, runs migrations, and builds frontend assets.

### Using Docker (Laravel Sail)

```bash
cp .env.example .env

# Start the containers
./vendor/bin/sail up -d

# Install dependencies and set up the application
./vendor/bin/sail composer setup
```

The application will be available at `http://localhost`.

### Local Development

```bash
composer dev
```

This starts the Laravel dev server, queue worker, log watcher (Pail), and Vite concurrently.

## Running Tests

```bash
composer test
```

Or directly with PHPUnit:

```bash
php artisan test
```

Tests use `Http::fake()` to mock external API calls (DummyJSON and NBU), so no network access is needed.

### Test Coverage

- **Catalog endpoint** — USD/UAH/EUR responses, price conversion, currency validation, HTTP method restrictions
- **Exchange rate endpoint** — USD/EUR JSON structure, rate values, HTTP method restrictions
- **Currency providers** — conversion logic, failover and caching behavior
- **Catalog usage tracking** — job execution and database records

## External APIs

| API | Purpose | URL |
|-----|---------|-----|
| DummyJSON | Smartphone product data | `https://dummyjson.com/products/category/smartphones` |
| NBU | Exchange rates (primary) | `https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange` |
| Open ER API | Exchange rates (fallback) | `https://open.er-api.com/v6/latest/UAH` |
