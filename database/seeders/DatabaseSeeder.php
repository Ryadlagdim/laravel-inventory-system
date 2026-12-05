<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Accessories', 'Displays', 'Ergonomics', 'Storage'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
