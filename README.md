# Cryptocurrency Price Tracker

Track crypto prices across multiple exchanges with historical data and price alerts.

## Features

- Real-time price tracking (100+ exchanges via CCXT)
- Historical price data and charts
- Price alerts (email, SMS, webhook)
- Portfolio tracking
- Arbitrage detection
- WebSocket price streaming
- API endpoints for integrations

## Usage

```bash
# Track price
php artisan crypto:track BTC/USD --exchange=binance

# Set alert
php artisan crypto:alert BTC/USD --above=50000 --notify=email

# Historical data
php artisan crypto:history BTC/USD --from="2019-01-01" --to="2019-12-31"

# Portfolio value
php artisan crypto:portfolio --user=1
```

## API

```php
// Get current price
CryptoTracker::price('BTC/USD', 'binance'); // 45000.00

// Historical prices
CryptoTracker::history('ETH/USD', '7 days');

// Price alert
Alert::create([
    'symbol' => 'BTC/USD',
    'condition' => 'above',
    'price' => 50000,
    'notify' => 'email'
]);
```

## Supported Exchanges

Binance, Coinbase, Kraken, Bitfinex, Huobi, and 100+ more via CCXT.

## Requirements

- PHP 7.2+
- Laravel 5.8
- Redis (for real-time updates)
