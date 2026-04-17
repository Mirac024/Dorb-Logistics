<?php

namespace Database\Seeders;

use App\Models\CompanyAddress;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $companyAddresses = CompanyAddress::all();

        if ($companyAddresses->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'in_progress', 'completed'];

        for ($i = 0; $i < 80; $i++) {
            $ca = $companyAddresses->random();

            Order::create([
                'delivery_date' => fake()->dateTimeBetween('-30 days', '+90 days')->format('Y-m-d'),
                'company_address_id' => $ca->id,
                'company_id' => $ca->company_id,
                'status' => fake()->randomElement($statuses),
                'quantity' => fake()->numberBetween(1, 30),
                'travel_distance' => fake()->numberBetween(1000, 50000),
                'price' => fake()->randomFloat(2, 50, 800),
            ]);
        }
    }
}
