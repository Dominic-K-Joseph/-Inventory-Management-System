<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warehouse;


class WarehouseController extends Controller
{
    public function report($id)
    {
        $warehouse = Warehouse::with('stocks.product')->findOrFail($id);

        $products = $warehouse->stocks->map(function ($stock) {

            $expiresSoon = $stock->expires_at 
                ? now()->diffInDays($stock->expires_at, false) <= 7
                : false;

            return [
                'product_id' => $stock->product->id,
                'product_name' => $stock->product->name,
                'quantity' => $stock->quantity,
                'expires_at' => $stock->expires_at,
                'expires_soon' => $expiresSoon,
            ];
        });

        return response()->json([
            'warehouse_id' => $warehouse->id,
            'warehouse_name' => $warehouse->name,
            'total_products' => $products->count(),
            'products' => $products
        ]);
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->delete();

        return response()->json(['message' => 'Warehouse soft deleted']);
    }
}
