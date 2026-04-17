<?php

namespace Database\Factories;

use App\Models\Truck;
use App\Models\TruckType;
use Illuminate\Database\Eloquent\Factories\Factory;

class TruckFactory extends Factory
{
    protected $model = Truck::class;

    public function definition(): array
    {
        return [
            'truck_type_id' => TruckType::inRandomOrder()->first()?->id ?? TruckType::factory()->create()->id,
            'license_plate' => strtoupper($this->faker->unique()->bothify('??-###-??')),
        ];
    }
}
