<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['PS5', 120000, 3], ['PS4', 80000, 4], ['Xbox', 90000, 2]] as [$name, $rate, $count]) {
            $cat = Category::create(['name' => $name, 'hourly_rate' => $rate]);
            for ($i = 1; $i <= $count; $i++) {
                $cat->devices()->create(['name' => "$name - $i"]);
            }
        }
    }
}
