<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\CompanyAddress;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 25; $i++) {
            $contact = User::factory()->create();

            $company = Company::factory()->create([
                'contact_person_id' => $contact->id,
                'country' => 'NL',
            ]);

            $company->users()->attach($contact->id);

            $primary = Address::factory()->create(['country' => 'NL']);
            CompanyAddress::create([
                'company_id' => $company->id,
                'address_id' => $primary->id,
                'is_primary' => true,
            ]);

            $secondary = Address::factory()->create(['country' => 'NL']);
            CompanyAddress::create([
                'company_id' => $company->id,
                'address_id' => $secondary->id,
                'is_primary' => false,
            ]);
        }
    }
}
