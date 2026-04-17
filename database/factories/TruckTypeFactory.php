<?php

namespace Database\Factories;

use App\Models\TruckType;
use Illuminate\Database\Eloquent\Factories\Factory;

class TruckTypeFactory extends Factory
{
    protected $model = TruckType::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Small Van', 'Medium Truck', 'Large Truck', 'Heavy Duty',
                'Flatbed', 'Refrigerated Truck', 'Box Truck', 'Curtainsider',
            ]),
            'capacity' => $this->faker->numberBetween(1000, 15000),
            'license_type' => $this->faker->randomElement(['C', 'D']),
        ];
    }
}
