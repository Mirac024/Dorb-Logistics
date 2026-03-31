<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'iban' => $this->faker->iban(),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'vat_number' => $this->faker->numberBetween(10000000, 99999999),
            'business_id' => $this->faker->word(),
            'country' => $this->faker->country(),
            'phone_number' => $this->faker->phoneNumber(),
            'contact_person_id' => User::inRandomOrder()->first()->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
