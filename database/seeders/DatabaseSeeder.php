<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\Order;
use App\Models\User;
use Database\Factories\AddressFactory;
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
        User::factory(10)->create();

        User::create([
            'first_name' => 'Admin',
            'infix' => 'Admin',
            'last_name' => 'admin',
            'phone_number' =>  '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'admin@test.com',
            'role' => Roles::ADMIN,
        ]);

        User::create([
            'first_name' => 'User',
            'infix' => 'User',
            'last_name' => 'User',
            'phone_number' =>  '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'customer@test.com',
            'role' => Roles::CUSTOMER
        ]);

        User::create([
            'first_name' => 'Planner',
            'infix' => 'planner',
            'last_name' => 'planner',
            'phone_number' =>  '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'planner@test.com',
            'role' => Roles::PLANNER
        ]);

        User::create([
            'first_name' => 'Driver',
            'infix' => 'Driver',
            'last_name' => 'Driver',
            'phone_number' =>  '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'driver@test.com',
            'role' => Roles::Driver
        ]);

        $companies = Company::factory(10)->create();

        foreach ($companies as $company) {
            $address = Address::factory()->create();
            $company->addresses()->attach($address->id);
        }

        Order::factory(20)->create();

    }
}
