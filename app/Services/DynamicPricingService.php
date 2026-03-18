<?php

namespace App\Services;

class DynamicPricingService
{
  public function calculate($basePrice, $stocks)
    {
        $totalStock = $stocks->sum('quantity');

        $price = $basePrice;

        if ($totalStock < 10) {
            $price *= 1.30;
        } elseif ($totalStock >= 10 && $totalStock <= 50) {
            $price *= 1.10;
        } elseif ($totalStock > 100) {
            $price *= 0.80;
        }

        $expiringStock = $stocks->filter(function ($stock) {
            return $stock->expires_at && now()->diffInDays($stock->expires_at, false) <= 7;
        })->sum('quantity');

        $normalStock = $totalStock - $expiringStock;

        if ($totalStock == 0) {
            return 0;
        }

        $expiringPrice = $price * 0.75;

        $finalPrice = (
            ($normalStock * $price) +
            ($expiringStock * $expiringPrice)
        ) / $totalStock;

        return round($finalPrice, 2);
    }
}