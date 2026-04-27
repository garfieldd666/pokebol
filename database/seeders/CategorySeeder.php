<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Pastikan Model Category sudah ada

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Normal'], ['name' => 'Fire'], ['name' => 'Water'],
            ['name' => 'Grass'], ['name' => 'Electric'], ['name' => 'Ice'],
            ['name' => 'Fighting'], ['name' => 'Poison'], ['name' => 'Ground'],
            ['name' => 'Flying'], ['name' => 'Bug'], ['name' => 'Rock'],
            ['name' => 'Ghost'], ['name' => 'Dragon'], ['name' => 'Dark'],
            ['name' => 'Steel'], ['name' => 'Psychic'], ['name' => 'Fairy'],
            ['name' => 'God'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}