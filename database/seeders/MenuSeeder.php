<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuSeeder extends Seeder
{
    public function run()
    {
        MenuItem::factory()->count(10)->create();
    }
}
