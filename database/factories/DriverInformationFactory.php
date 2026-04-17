<?php

namespace Database\Factories;

use App\Enum\Roles;
use App\Models\DriverInformation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverInformationFactory extends Factory
{
    protected $model = DriverInformation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::where('role', Roles::DRIVER->value)->inRandomOrder()->first()?->id,
            'licenses' => $this->faker->randomElements(['B', 'C', 'D', 'BE', 'CE'], $this->faker->numberBetween(1, 3)),
            'license_number' => strtoupper($this->faker->unique()->bothify('??-###-??')),
            'license_expiry_date' => $this->faker->dateTimeBetween('+6 months', '+5 years')->format('Y-m-d'),
        ];
    }
}
