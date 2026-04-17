<?php

namespace Database\Factories;

use App\Enum\Roles;
use App\Models\DriverInformation;
use App\Models\Route;
use App\Models\Trailer;
use App\Models\Truck;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    protected $model = Route::class;

    public function definition(): array
    {
        return [
            'driver_information_id' => DriverInformation::inRandomOrder()->first()?->id,
            'truck_id' => Truck::inRandomOrder()->first()?->id,
            'trailer_id' => $this->faker->boolean(60) ? Trailer::inRandomOrder()->first()?->id : null,
            'planner_id' => User::where('role', Roles::PLANNER->value)->inRandomOrder()->first()?->id,
            'starts_at' => $this->faker->dateTimeBetween('-60 days', '+30 days')->format('Y-m-d'),
        ];
    }
}
