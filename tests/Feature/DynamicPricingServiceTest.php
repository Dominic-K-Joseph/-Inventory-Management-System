<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\DynamicPricingService;

class DynamicPricingServiceTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_price_increases_when_stock_is_low()
    {
        $service = new DynamicPricingService();

        $basePrice = 100;
        $totalStock = 5; 

        $finalPrice = $service->calculate($basePrice, $totalStock);

        $this->assertEquals(130, $finalPrice);
    }
}
