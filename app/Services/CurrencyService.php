<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyService
{
    protected string $cacheKey = 'exchange_rate.usd_to_vnd';
    protected int $ttlMinutes = 60;
    protected float $fallbackRate = 25000.0;

    /**
     * Convert USD price to VND using cached exchange rate.
     */
    public function convertToVND(float $usdPrice): float
    {
        $rate = $this->getRate();

        return round($usdPrice * $rate, 2);
    }

    /**
     * Get USD->VND rate (cached).
     */
    public function getRate(): float
    {
        return Cache::remember($this->cacheKey, $this->ttlMinutes * 60, function () {
            try {
                $response = Http::timeout(5)->get('https://api.exchangerate-api.com/v4/latest/USD');
                if (! $response->successful()) {
                    return $this->fallbackRate;
                }

                $json = $response->json();
                if (! isset($json['rates']['VND'])) {
                    return $this->fallbackRate;
                }

                $rate = (float) $json['rates']['VND'];
                if ($rate <= 0) {
                    return $this->fallbackRate;
                }

                return $rate;
            } catch (\Throwable $e) {
                return $this->fallbackRate;
            }
        });
    }
}
