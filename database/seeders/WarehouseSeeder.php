<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warehouse;


class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Warehouse::updateOrCreate([
            'name' => 'Warehouse 1',
            'latitude' => 10.123456,
            'longitude' => 76.123456
        ]);

        Warehouse::updateOrCreate([
            'name' => 'Warehouse 2',
            'latitude' => 11.223344,
            'longitude' => 75.998877
        ]);
    }
}
