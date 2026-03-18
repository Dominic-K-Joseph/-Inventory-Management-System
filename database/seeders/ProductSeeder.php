<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Product::updateOrCreate([
            'name' => 'Laptop',
            'base_price' => 50000
     ]);

        Product::updateOrCreate([
            'name' => 'Mobile',
            'base_price' => 20000
        ]);

        Product::updateOrCreate([
            'name' => 'Tablet',
            'base_price' => 15000
        ]);
    }
}
