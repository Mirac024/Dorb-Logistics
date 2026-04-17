<?php

namespace Database\Seeders;

use App\Models\Truck;
use App\Models\TruckType;
use Illuminate\Database\Seeder;

class TruckSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Small Van',           'capacity' => 1500,  'license_type' => 'C'],
            ['name' => 'Medium Truck',         'capacity' => 5000,  'license_type' => 'C'],
            ['name' => 'Large Truck',          'capacity' => 10000, 'license_type' => 'C'],
            ['name' => 'Heavy Duty',           'capacity' => 15000, 'license_type' => 'D'],
            ['name' => 'Refrigerated Truck',   'capacity' => 6000,  'license_type' => 'C'],
            ['name' => 'Flatbed',              'capacity' => 8000,  'license_type' => 'D'],
        ];

        foreach ($types as $type) {
            TruckType::create($type);
        }

        Truck::factory()->count(25)->create();
    }
}
