<?php

namespace Database\Seeders;

use App\Enum\Roles;
use App\Models\Address;
use App\Models\Company;
use App\Models\CompanyAddress;
use App\Models\DriverInformation;
use App\Models\Order;
use App\Models\Truck;
use App\Models\TruckType;
use App\Models\User;
use Illuminate\Database\Seeder;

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
            'phone_number' => '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'admin@test.com',
            'role' => Roles::ADMIN,
        ]);

        $customer = User::create([
            'first_name' => 'User',
            'infix' => 'User',
            'last_name' => 'User',
            'phone_number' => '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'customer@test.com',
            'role' => Roles::CUSTOMER,
        ]);

        User::create([
            'first_name' => 'Planner',
            'infix' => 'planner',
            'last_name' => 'planner',
            'phone_number' => '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'planner@test.com',
            'role' => Roles::PLANNER,
        ]);

        User::create([
            'first_name' => 'Driver',
            'infix' => 'Driver',
            'last_name' => 'Driver',
            'phone_number' => '0629140945',
            'password' => bcrypt('password'),
            'iban' => '14141414141',
            'email' => 'driver@test.com',
            'role' => Roles::DRIVER,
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
        $driverInfoSeed = DriverInformation::create([
            'user_id' => $driverUser->id,
            'licenses' => ['B', 'C'],
            'license_number' => 'TEST-001',
            'license_expiry_date' => '2030-01-01',
        ]);

        $driverInfoMain = DriverInformation::create([
            'user_id' => User::where('email', 'driver@test.com')->value('id'),
            'licenses' => ['B', 'C'],
            'license_number' => 'TEST-002',
            'license_expiry_date' => '2030-01-01',
        ]);

        // -------------------------
        // 3️⃣ Truck type + truck
        // -------------------------
        $truckType = TruckType::create([
            'name' => 'Medium Truck',
            'capacity' => 3000,
            'license_type' => 'C',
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

        // -------------------------
        // 5️⃣ Arnhem bedrijf
        // -------------------------
        $contactArnhem = User::create([
            'first_name' => 'Thomas',
            'infix' => 'van',
            'last_name' => 'Rijn',
            'phone_number' => '0612345699',
            'password' => bcrypt('password'),
            'iban' => 'NL91ABNA0417164300',
            'email' => 'thomas@dorb-arnhem.nl',
            'role' => Roles::CUSTOMER,
        ]);

        $companyArnhem = Company::create([
            'name' => 'DORB Arnhem BV',
            'email' => 'info@dorb-arnhem.nl',
            'country' => 'NL',
            'iban' => 'NL91ABNA0417164300',
            'vat_number' => 'NL856234789B01',
            'business_id' => '67234891',
            'phone_number' => '0264512378',
            'contact_person_id' => $contactArnhem->id,
        ]);

        $addressArnhem = Address::create([
            'street' => 'Kronenburgsingel',
            'house_number' => '2',
            'postal_code' => '6831GM',
            'city' => 'Arnhem',
            'province' => 'Gelderland',
            'country' => 'NL',
        ]);

        CompanyAddress::create([
            'company_id' => $companyArnhem->id,
            'address_id' => $addressArnhem->id,
            'is_primary' => true,
        ]);

        $companyArnhem->users()->attach($contactArnhem->id);

        // -------------------------
        // 6️⃣ Eindhoven bedrijf
        // -------------------------
        $contactEindhoven = User::create([
            'first_name' => 'Lisa',
            'infix' => 'de',
            'last_name' => 'Groot',
            'phone_number' => '0401234567',
            'password' => bcrypt('password'),
            'iban' => 'NL20INGB0001234567',
            'email' => 'lisa@dorb-eindhoven.nl',
            'role' => Roles::CUSTOMER,
        ]);

        $companyEindhoven = Company::create([
            'name' => 'DORB Eindhoven BV',
            'email' => 'info@dorb-eindhoven.nl',
            'country' => 'NL',
            'iban' => 'NL20INGB0001234567',
            'vat_number' => 'NL123987456B01',
            'business_id' => '58391024',
            'phone_number' => '0401234567',
            'contact_person_id' => $contactEindhoven->id,
        ]);

        $addressEindhoven = Address::create([
            'street' => 'Vestdijk',
            'house_number' => '51',
            'postal_code' => '5611CA',
            'city' => 'Eindhoven',
            'province' => 'Noord-Brabant',
            'country' => 'NL',
        ]);

        CompanyAddress::create([
            'company_id' => $companyEindhoven->id,
            'address_id' => $addressEindhoven->id,
            'is_primary' => true,
        ]);

        $companyEindhoven->users()->attach($contactEindhoven->id);

        $addr1 = Address::create(['street' => 'Damstraat',   'house_number' => '1',  'postal_code' => '1012JS', 'city' => 'Amsterdam', 'country' => 'NL']);
        $addr2 = Address::create(['street' => 'Coolsingel',  'house_number' => '50', 'postal_code' => '3011AD', 'city' => 'Rotterdam', 'country' => 'NL']);
        $addr3 = Address::create(['street' => 'Markt',       'house_number' => '10', 'postal_code' => '5611EC', 'city' => 'Eindhoven', 'country' => 'NL']);
        $addr4 = Address::create(['street' => 'Grote Markt', 'house_number' => '1',  'postal_code' => '9712HN', 'city' => 'Groningen', 'country' => 'NL']);
        $addr5 = Address::create(['street' => 'Neude',       'house_number' => '5',  'postal_code' => '3512AD', 'city' => 'Utrecht',   'country' => 'NL']);

        $companyAddresses = [];
        $companyAddresses[] = CompanyAddress::create(['company_id' => $company->id, 'address_id' => $addr1->id, 'is_primary' => true]);
        $companyAddresses[] = CompanyAddress::create(['company_id' => $company->id, 'address_id' => $addr2->id, 'is_primary' => false]);
        $companyAddresses[] = CompanyAddress::create(['company_id' => $company->id, 'address_id' => $addr3->id, 'is_primary' => false]);
        $companyAddresses[] = CompanyAddress::create(['company_id' => $company->id, 'address_id' => $addr4->id, 'is_primary' => false]);
        $companyAddresses[] = CompanyAddress::create(['company_id' => $company->id, 'address_id' => $addr5->id, 'is_primary' => false]);

        $company->users()->attach($user1->id);
        $company->users()->attach($customer->id);

        $order1 = Order::create(['company_id' => $company->id, 'company_address_id' => $companyAddresses[0]->id, 'delivery_date' => now()->addDay(),    'status' => 'in_progress', 'travel_distance' => 12000, 'price' => 150, 'quantity' => 7]);
        $order2 = Order::create(['company_id' => $company->id, 'company_address_id' => $companyAddresses[1]->id, 'delivery_date' => now()->addDays(2),  'status' => 'in_progress', 'travel_distance' => 8000,  'price' => 100, 'quantity' => 9]);
        $order3 = Order::create(['company_id' => $company->id, 'company_address_id' => $companyAddresses[2]->id, 'delivery_date' => now()->addDays(3),  'status' => 'pending',     'travel_distance' => 15000, 'price' => 200, 'quantity' => 12]);
        $order4 = Order::create(['company_id' => $company->id, 'company_address_id' => $companyAddresses[3]->id, 'delivery_date' => now()->subDay(),    'status' => 'completed',   'travel_distance' => 20000, 'price' => 250, 'quantity' => 15]);
        $order5 = Order::create(['company_id' => $company->id, 'company_address_id' => $companyAddresses[4]->id, 'delivery_date' => now()->subDays(3),  'status' => 'completed',   'travel_distance' => 5000,  'price' => 80,  'quantity' => 4]);

        // -------------------------
        // Test routes voor driver@test.com
        // -------------------------
        $routeVandaag = \App\Models\Route::create([
            'driver_information_id' => $driverInfoMain->id,
            'truck_id'              => $truck->id,
            'planner_id'            => User::where('email', 'planner@test.com')->value('id'),
            'starts_at'             => now()->toDateString(),
            'status'                => 'planned',
        ]);
        $routeVandaag->orders()->attach($order1->id, ['sequence' => 1]);
        $routeVandaag->orders()->attach($order2->id, ['sequence' => 2]);

        $routeToekomst = \App\Models\Route::create([
            'driver_information_id' => $driverInfoMain->id,
            'truck_id'              => $truck->id,
            'planner_id'            => User::where('email', 'planner@test.com')->value('id'),
            'starts_at'             => now()->addDays(3)->toDateString(),
            'status'                => 'planned',
        ]);
        $routeToekomst->orders()->attach($order3->id, ['sequence' => 1]);

        $routeVerleden = \App\Models\Route::create([
            'driver_information_id' => $driverInfoMain->id,
            'truck_id'              => $truck->id,
            'planner_id'            => User::where('email', 'planner@test.com')->value('id'),
            'starts_at'             => now()->subDays(2)->toDateString(),
            'status'                => 'completed',
        ]);
        $routeVerleden->orders()->attach($order4->id, ['sequence' => 1]);
        $routeVerleden->orders()->attach($order5->id, ['sequence' => 2]);

        // -------------------------
        // Bulk data (80+ records)
        // -------------------------
        $this->call([
            TrailerSeeder::class,
            TruckSeeder::class,
            CustomerSeeder::class,
            DriverSeeder::class,
            OrderSeeder::class,
            RouteSeeder::class,
        ]);
    }
}
