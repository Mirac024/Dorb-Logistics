<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'delivery_date' => Carbon::now(),
            'company_address_id' => Address::inRandomOrder()->first()->id,
            'status' => 'pending',
            'amount' => $this->faker->numberBetween(1, 30),
            'travel_distance' => $this->faker->numberBetween(10, 500),
            'price' => $this->faker->randomFloat(2, 10, 100),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
