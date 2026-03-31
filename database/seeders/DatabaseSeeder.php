<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Truck;
use App\Models\TruckType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enum\Roles;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $truckType = TruckType::firstOrCreate(
            ['name' => 'Standaard vrachtwagen'],
            [
                'capacity'     => 500,
                'license_type' => 'C',
                'hasTrailer'   => false,
            ]
        );

        Truck::firstOrCreate(
            ['license_plate' => 'AB-123-C'],
            ['truck_type_id' => $truckType->id]
        );
    }
}
