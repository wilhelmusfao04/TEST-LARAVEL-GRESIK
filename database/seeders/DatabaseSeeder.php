<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sppd;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Sppd::factory()->count(10)->create();
    }
}
