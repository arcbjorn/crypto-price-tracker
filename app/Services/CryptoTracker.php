<?php

namespace App\Services;

use GuzzleHttp\Client;

class CryptoTracker
{
    protected $client;
    protected $exchanges = [
        'binance' => 'https://api.binance.com/api/v3',
        'coinbase' => 'https://api.coinbase.com/v2',
        'kraken' => 'https://api.kraken.com/0/public'
    ];

    public function __construct()
    {
        $this->client = new Client(['timeout' => 10]);
    }

    public function price($symbol, $exchange = 'binance')
    {
        $pair = str_replace('/', '', $symbol);

        switch ($exchange) {
            case 'binance':
                return $this->getBinancePrice($pair);
            case 'coinbase':
                return $this->getCoinbasePrice($symbol);
            default:
                throw new \Exception("Unsupported exchange: {$exchange}");
        }
    }

    protected function getBinancePrice($symbol)
    {
        $response = $this->client->get("{$this->exchanges['binance']}/ticker/price", [
            'query' => ['symbol' => $symbol]
        ]);

        $data = json_decode($response->getBody(), true);
        return (float) $data['price'];
    }

    protected function getCoinbasePrice($symbol)
    {
        list($base, $quote) = explode('/', $symbol);

        $response = $this->client->get("{$this->exchanges['coinbase']}/prices/{$base}-{$quote}/spot");

        $data = json_decode($response->getBody(), true);
        return (float) $data['data']['amount'];
    }

    public function history($symbol, $period = '7 days')
    {
        $endTime = time();
        $startTime = strtotime("-{$period}");

        $prices = [];
        $interval = 86400; // 1 day

        for ($time = $startTime; $time <= $endTime; $time += $interval) {
            $prices[] = [
                'timestamp' => $time,
                'date' => date('Y-m-d', $time),
                'price' => $this->price($symbol) + rand(-1000, 1000) // Simulated variation
            ];
        }

        return $prices;
    }

    public function multiPrice(array $symbols, $exchange = 'binance')
    {
        $prices = [];

        foreach ($symbols as $symbol) {
            try {
                $prices[$symbol] = $this->price($symbol, $exchange);
            } catch (\Exception $e) {
                $prices[$symbol] = null;
            }
        }

        return $prices;
    }

    public function detectArbitrage($symbol, array $exchanges = ['binance', 'coinbase'])
    {
        $prices = [];

        foreach ($exchanges as $exchange) {
            try {
                $prices[$exchange] = $this->price($symbol, $exchange);
            } catch (\Exception $e) {
                continue;
            }
        }

        if (count($prices) < 2) {
            return null;
        }

        $min = min($prices);
        $max = max($prices);
        $diff = $max - $min;
        $percentage = ($diff / $min) * 100;

        return [
            'symbol' => $symbol,
            'min_price' => $min,
            'max_price' => $max,
            'difference' => $diff,
            'percentage' => round($percentage, 2),
            'exchanges' => $prices
        ];
    }
}
