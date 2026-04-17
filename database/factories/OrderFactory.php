<?php

namespace Database\Factories;

use App\Models\CompanyAddress;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $companyAddress = CompanyAddress::inRandomOrder()->first();

        return [
            'delivery_date' => $this->faker->dateTimeBetween('-30 days', '+60 days')->format('Y-m-d'),
            'company_address_id' => $companyAddress?->id,
            'company_id' => $companyAddress?->company_id,
            'status' => $this->faker->randomElement(['pending', 'in_progress', 'completed']),
            'quantity' => $this->faker->numberBetween(1, 30),
            'travel_distance' => $this->faker->numberBetween(1000, 50000),
            'price' => $this->faker->randomFloat(2, 50, 500),
        ];
    }
}
