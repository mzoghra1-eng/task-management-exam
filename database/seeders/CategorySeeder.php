<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Work',
            'color' => 'blue',
        ]);

        Category::create([
            'name' => 'Study',
            'color' => 'green',
        ]);

        Category::create([
            'name' => 'Personal',
            'color' => 'yellow',
        ]);

        Category::create([
            'name' => 'Home',
            'color' => 'red',
        ]);

        Category::create([
            'name' => 'Urgent',
            'color' => 'black',
        ]);
    }
}