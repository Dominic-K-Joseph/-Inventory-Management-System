<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\DynamicPricingService;

class ProductController extends Controller
{
    public function index(DynamicPricingService $pricingService)
    {
        $products = Product::with('stocks')->get();

        $data = $products->map(function ($product) use ($pricingService) {

            $totalStock = $product->stocks->sum('quantity');

            // Find nearest expiry 
            $nearestExpiry = $product->stocks
                ->whereNotNull('expires_at')
                ->sortBy('expires_at')
                ->first()?->expires_at;

           $price = $pricingService->calculate(
            $product->base_price,
            $product->stocks
            );

            return [
                'id' => $product->id,
                'name' => $product->name,
                'base_price' => $product->base_price,
                'final_price' => $price,
                'total_stock' => $totalStock,
                'nearest_expiry' => $nearestExpiry,
            ];
        });

        return response()->json([
            'message' => 'Products fetched successfully',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product soft deleted']);
    }

}