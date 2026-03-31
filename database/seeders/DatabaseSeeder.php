<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Models\User;
use App\Models\Truck;
use App\Models\TruckType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DriverInformation;
use App\Models\CompanyAddress;
use Carbon\Carbon;
use App\Enum\Roles;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // -------------------------
        // 1️⃣ Users / contact persons
        // -------------------------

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
            'role' => Roles::DRIVER
        ]);

        $user1 = User::create([
            'first_name' => 'Jan',
            'last_name' => 'Jansen',
            'email' => 'jan@test.nl',
            'password' => bcrypt('password'),
            'phone_number' => '0612345678',
            'role' => Roles::CUSTOMER->value, // ✅ enum value
        ]);

        $user2 = User::create([
            'first_name' => 'Piet',
            'last_name' => 'Pietersen',
            'email' => 'piet@test.nl',
            'password' => bcrypt('password'),
            'phone_number' => '0687654321',
            'role' => Roles::CUSTOMER->value,
        ]);

        // Driver user
        $driverUser = User::create([
            'first_name' => 'Klaas',
            'last_name' => 'Klaassen',
            'email' => 'klaas@driver.nl',
            'password' => bcrypt('password'),
            'phone_number' => '0698765432',
            'role' => Roles::DRIVER->value,
        ]);

        // -------------------------
        // 2️⃣ Driver information
        // -------------------------
        $driver = DriverInformation::create([
            'user_id' => $driverUser->id,
            'license' => 'C',
        ]);

        // -------------------------
        // 3️⃣ Truck type + truck
        // -------------------------
        $truckType = TruckType::create([
            'name' => 'Medium Truck',
            'capacity' => 3000,
            'license_type' => 'C',
            'hasTrailer' => false,
        ]);

        $truck = Truck::create([
            'truck_type_id' => $truckType->id,
            'license_plate' => 'AB-123-CD',
        ]);

        // -------------------------
        // 4️⃣ Company + address
        // -------------------------
        $company = Company::create([
            'iban' => 'NL00BANK0123456789',
            'name' => 'Test Company',
            'email' => 'contact@testcompany.nl',
            'vat_number' => 'NL123456789B01',
            'business_id' => 'TC1',
            'country' => 'NL',
            'phone_number' => '0611111111',
            'contact_person_id' => $user1->id,
        ]);

        Address::insert([
            ['street' => 'Damstraat', 'house_number' => '1', 'postal_code' => '1012JS', 'city' => 'Amsterdam', 'country' => 'NL'],
            ['street' => 'Coolsingel', 'house_number' => '50', 'postal_code' => '3011AD', 'city' => 'Rotterdam', 'country' => 'NL'],
            ['street' => 'Markt', 'house_number' => '10', 'postal_code' => '5611EC', 'city' => 'Eindhoven', 'country' => 'NL'],
            ['street' => 'Grote Markt', 'house_number' => '1', 'postal_code' => '9712HN', 'city' => 'Groningen', 'country' => 'NL'],
            ['street' => 'Neude', 'house_number' => '5', 'postal_code' => '3512AD', 'city' => 'Utrecht', 'country' => 'NL'],
        ]);

        CompanyAddress::insert([
            ['company_id' => $company->id, 'address_id' => 1, 'is_primary' => true],
            ['company_id' => $company->id, 'address_id' => 2, 'is_primary' => false],
            ['company_id' => $company->id, 'address_id' => 3, 'is_primary' => false],
            ['company_id' => $company->id, 'address_id' => 4, 'is_primary' => false],
            ['company_id' => $company->id, 'address_id' => 5, 'is_primary' => false],
        ]);

        $company->users()->attach($user1->id);

        Order::insert([
            [
                'company_address_id' => 1,
                'delivery_date' => now()->addDay(),
                'status' => 'pending',
                'travel_distance' => 12000,
                'price' => 150,
                'quantity' => 7
            ],
            [
                'company_address_id' => 2,
                'delivery_date' => now()->addDays(2),
                'status' => 'pending',
                'travel_distance' => 8000,
                'price' => 100,
                'quantity' => 9
            ],
            [
                'company_address_id' => 3,
                'delivery_date' => now()->addDays(3),
                'status' => 'pending',
                'travel_distance' => 15000,
                'price' => 200,
                'quantity' => 12
            ],
            [
                'company_address_id' => 4,
                'delivery_date' => now()->addDays(1),
                'status' => 'pending',
                'travel_distance' => 20000,
                'price' => 250,
                'quantity' => 15
            ],
            [
                'company_address_id' => 5,
                'delivery_date' => now()->addDays(4),
                'status' => 'pending',
                'travel_distance' => 5000,
                'price' => 80,
                'quantity' => 4
            ],
        ]);
    }
}
