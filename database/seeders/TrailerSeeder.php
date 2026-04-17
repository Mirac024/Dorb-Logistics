<?php

namespace Database\Seeders;

use App\Models\Trailer;
use Illuminate\Database\Seeder;

class TrailerSeeder extends Seeder
{
    public function run(): void
    {
        Trailer::factory()->count(25)->create();
    }
}
