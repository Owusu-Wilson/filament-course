<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Beverages', 'description' => 'Drinks and refreshments'],
            ['name' => 'Dairy', 'description' => 'Milk, cheese, yogurt, etc.'],
            ['name' => 'Snacks', 'description' => 'Chips, biscuits, and other snacks'],
            ['name' => 'Grains & Flour', 'description' => 'Rice, flour, pasta, etc.'],
            ['name' => 'Spices & Condiments', 'description' => 'Seasoning and sauces'],
            ['name' => 'Household', 'description' => 'Cleaning and home products'],
            ['name' => 'Personal Care', 'description' => 'Soaps, toothpaste, shampoo'],
            ['name' => 'Frozen Foods', 'description' => 'Ice cream, frozen meat, etc.'],
            ['name' => 'Cooking Oils', 'description' => 'Vegetable oils and spreads'],
        ];

        DB::table('categories')->insert($categories);
    }
}
