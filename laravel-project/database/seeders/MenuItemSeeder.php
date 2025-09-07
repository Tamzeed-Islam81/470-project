<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $menuItems = [
            // Appetizers
            [
                'category_id' => $categories['appetizers']->id,
                'name' => 'Buffalo Wings',
                'slug' => 'buffalo-wings',
                'description' => 'Spicy buffalo wings served with ranch dressing',
                'price' => 8.99,
                'is_available' => true,
                'is_featured' => true,
                'ingredients' => 'Chicken wings, buffalo sauce, ranch dressing',
                'allergens' => 'Contains dairy',
                'prep_time' => 15,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['appetizers']->id,
                'name' => 'Mozzarella Sticks',
                'slug' => 'mozzarella-sticks',
                'description' => 'Crispy mozzarella sticks with marinara sauce',
                'price' => 6.99,
                'is_available' => true,
                'ingredients' => 'Mozzarella cheese, breadcrumbs, marinara sauce',
                'allergens' => 'Contains dairy, gluten',
                'prep_time' => 10,
                'sort_order' => 2
            ],

            // Main Courses
            [
                'category_id' => $categories['main-courses']->id,
                'name' => 'Grilled Salmon',
                'slug' => 'grilled-salmon',
                'description' => 'Fresh Atlantic salmon grilled to perfection',
                'price' => 18.99,
                'is_available' => true,
                'is_featured' => true,
                'ingredients' => 'Atlantic salmon, herbs, lemon',
                'allergens' => 'Contains fish',
                'prep_time' => 20,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['main-courses']->id,
                'name' => 'Chicken Parmesan',
                'slug' => 'chicken-parmesan',
                'description' => 'Breaded chicken breast with marinara and mozzarella',
                'price' => 16.99,
                'is_available' => true,
                'ingredients' => 'Chicken breast, breadcrumbs, marinara, mozzarella',
                'allergens' => 'Contains dairy, gluten, eggs',
                'prep_time' => 25,
                'sort_order' => 2
            ],

            // Pizza
            [
                'category_id' => $categories['pizza']->id,
                'name' => 'Margherita Pizza',
                'slug' => 'margherita-pizza',
                'description' => 'Classic pizza with tomato sauce, mozzarella, and basil',
                'price' => 14.99,
                'is_available' => true,
                'is_featured' => true,
                'ingredients' => 'Pizza dough, tomato sauce, mozzarella, fresh basil',
                'allergens' => 'Contains dairy, gluten',
                'prep_time' => 18,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['pizza']->id,
                'name' => 'Pepperoni Pizza',
                'slug' => 'pepperoni-pizza',
                'description' => 'Classic pepperoni pizza with extra cheese',
                'price' => 16.99,
                'is_available' => true,
                'ingredients' => 'Pizza dough, tomato sauce, mozzarella, pepperoni',
                'allergens' => 'Contains dairy, gluten, pork',
                'prep_time' => 18,
                'sort_order' => 2
            ],

            // Burgers
            [
                'category_id' => $categories['burgers']->id,
                'name' => 'Classic Cheeseburger',
                'slug' => 'classic-cheeseburger',
                'description' => 'Beef patty with cheese, lettuce, tomato, and onion',
                'price' => 12.99,
                'is_available' => true,
                'ingredients' => 'Beef patty, cheese, lettuce, tomato, onion, bun',
                'allergens' => 'Contains dairy, gluten, beef',
                'prep_time' => 15,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['burgers']->id,
                'name' => 'BBQ Bacon Burger',
                'slug' => 'bbq-bacon-burger',
                'description' => 'Beef patty with BBQ sauce, bacon, and cheddar cheese',
                'price' => 15.99,
                'is_available' => true,
                'is_featured' => true,
                'ingredients' => 'Beef patty, BBQ sauce, bacon, cheddar cheese, bun',
                'allergens' => 'Contains dairy, gluten, beef, pork',
                'prep_time' => 18,
                'sort_order' => 2
            ],

            // Salads
            [
                'category_id' => $categories['salads']->id,
                'name' => 'Caesar Salad',
                'slug' => 'caesar-salad',
                'description' => 'Fresh romaine lettuce with Caesar dressing and croutons',
                'price' => 9.99,
                'is_available' => true,
                'ingredients' => 'Romaine lettuce, Caesar dressing, croutons, parmesan',
                'allergens' => 'Contains dairy, gluten, eggs',
                'prep_time' => 8,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['salads']->id,
                'name' => 'Garden Salad',
                'slug' => 'garden-salad',
                'description' => 'Mixed greens with vegetables and your choice of dressing',
                'price' => 8.99,
                'is_available' => true,
                'ingredients' => 'Mixed greens, tomatoes, cucumbers, carrots, dressing',
                'allergens' => 'May contain dairy',
                'prep_time' => 5,
                'sort_order' => 2
            ],

            // Desserts
            [
                'category_id' => $categories['desserts']->id,
                'name' => 'Chocolate Cake',
                'slug' => 'chocolate-cake',
                'description' => 'Rich chocolate cake with chocolate frosting',
                'price' => 6.99,
                'is_available' => true,
                'ingredients' => 'Chocolate cake, chocolate frosting',
                'allergens' => 'Contains dairy, eggs, gluten',
                'prep_time' => 5,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['desserts']->id,
                'name' => 'Ice Cream Sundae',
                'slug' => 'ice-cream-sundae',
                'description' => 'Vanilla ice cream with chocolate sauce and whipped cream',
                'price' => 5.99,
                'is_available' => true,
                'ingredients' => 'Vanilla ice cream, chocolate sauce, whipped cream',
                'allergens' => 'Contains dairy',
                'prep_time' => 3,
                'sort_order' => 2
            ],

            // Beverages
            [
                'category_id' => $categories['beverages']->id,
                'name' => 'Coca Cola',
                'slug' => 'coca-cola',
                'description' => 'Classic Coca Cola soft drink',
                'price' => 2.99,
                'is_available' => true,
                'ingredients' => 'Coca Cola',
                'allergens' => 'None',
                'prep_time' => 1,
                'sort_order' => 1
            ],
            [
                'category_id' => $categories['beverages']->id,
                'name' => 'Fresh Orange Juice',
                'slug' => 'fresh-orange-juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 3.99,
                'is_available' => true,
                'ingredients' => 'Fresh oranges',
                'allergens' => 'None',
                'prep_time' => 2,
                'sort_order' => 2
            ]
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}
