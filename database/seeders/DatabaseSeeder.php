<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::create([
            'first_name' => 'Mirac',
            'infix' => 'bomba',
            'last_name' => 'karmil',
            'email' => 'mirackarmil61@gmail.com',
            'password' => 'joepKleineTorta',
            'iban' => 'IBAN ABNA 62 4328 2342 32',
            'phone_number' => '06-39326968',
            'role' => Roles::PLANNER
        ]);
    }
}
