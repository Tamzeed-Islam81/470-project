<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Appetizers',
                'slug' => 'appetizers',
                'description' => 'Start your meal with our delicious appetizers',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Main Courses',
                'slug' => 'main-courses',
                'description' => 'Hearty main dishes to satisfy your hunger',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Pizza',
                'slug' => 'pizza',
                'description' => 'Fresh, hot pizza made to order',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Burgers',
                'slug' => 'burgers',
                'description' => 'Juicy burgers with fresh ingredients',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Salads',
                'slug' => 'salads',
                'description' => 'Fresh, healthy salads',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Desserts',
                'slug' => 'desserts',
                'description' => 'Sweet treats to end your meal',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'Refreshing drinks and beverages',
                'is_active' => true,
                'sort_order' => 7
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
