<?php

namespace Database\Seeders;

use App\Enum\Roles;
use App\Models\DriverInformation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $user = User::factory()->create();
            $user->role = Roles::DRIVER->value;
            $user->save();

            DriverInformation::create([
                'user_id' => $user->id,
                'licenses' => fake()->randomElements(['B', 'C', 'D', 'BE', 'CE'], fake()->numberBetween(1, 3)),
                'license_number' => strtoupper(fake()->unique()->bothify('??-###-??')),
                'license_expiry_date' => fake()->dateTimeBetween('+6 months', '+5 years')->format('Y-m-d'),
            ]);
        }
    }
}
