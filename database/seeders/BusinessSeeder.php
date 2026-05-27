<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Business\Models\Business;

class BusinessSeeder extends Seeder
{
    public function run(): void
    {
        Business::factory()->count(5)->create();
    }
}