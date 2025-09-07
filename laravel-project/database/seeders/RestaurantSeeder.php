<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Pizza Palace',
                'description' => 'Authentic Italian pizza made with fresh ingredients and traditional recipes.',
                'address' => '123 Main Street, Downtown',
                'phone' => '(555) 123-4567',
                'email' => 'info@pizzapalace.com',
                'delivery_fee' => 2.99,
                'min_order_amount' => 15.00,
                'estimated_delivery_time' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Burger Barn',
                'description' => 'Juicy burgers, crispy fries, and delicious milkshakes. A classic American diner experience.',
                'address' => '456 Oak Avenue, Midtown',
                'phone' => '(555) 234-5678',
                'email' => 'orders@burgerbarn.com',
                'delivery_fee' => 3.49,
                'min_order_amount' => 12.00,
                'estimated_delivery_time' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Sushi Zen',
                'description' => 'Fresh sushi and Japanese cuisine prepared by master chefs with premium ingredients.',
                'address' => '789 Cherry Lane, Uptown',
                'phone' => '(555) 345-6789',
                'email' => 'hello@sushizen.com',
                'delivery_fee' => 4.99,
                'min_order_amount' => 25.00,
                'estimated_delivery_time' => 35,
                'is_active' => true,
            ],
            [
                'name' => 'Taco Fiesta',
                'description' => 'Authentic Mexican tacos, burritos, and quesadillas with fresh salsas and guacamole.',
                'address' => '321 Pine Street, Westside',
                'phone' => '(555) 456-7890',
                'email' => 'info@tacofiesta.com',
                'delivery_fee' => 2.49,
                'min_order_amount' => 10.00,
                'estimated_delivery_time' => 18,
                'is_active' => true,
            ],
            [
                'name' => 'Noodle House',
                'description' => 'Fresh Asian noodles, stir-fries, and soups made with authentic recipes and fresh vegetables.',
                'address' => '654 Elm Drive, Eastside',
                'phone' => '(555) 567-8901',
                'email' => 'orders@noodlehouse.com',
                'delivery_fee' => 3.99,
                'min_order_amount' => 18.00,
                'estimated_delivery_time' => 22,
                'is_active' => true,
            ],
        ];

        foreach ($restaurants as $restaurantData) {
            $restaurant = Restaurant::create($restaurantData);

            // Create categories for each restaurant
            $categories = [
                ['name' => 'Appetizers', 'description' => 'Start your meal right'],
                ['name' => 'Main Courses', 'description' => 'Our signature dishes'],
                ['name' => 'Beverages', 'description' => 'Refreshing drinks'],
            ];

            foreach ($categories as $categoryData) {
                $category = Category::create([
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'restaurant_id' => $restaurant->id,
                    'is_active' => true,
                ]);

                // Create menu items for each category
                $menuItems = $this->getMenuItemsForCategory($categoryData['name'], $restaurant->name);
                
                foreach ($menuItems as $itemData) {
                    MenuItem::create([
                        'category_id' => $category->id,
                        'restaurant_id' => $restaurant->id,
                        'name' => $itemData['name'],
                        'description' => $itemData['description'],
                        'price' => $itemData['price'],
                        'is_available' => true,
                        'is_featured' => $itemData['is_featured'] ?? false,
                        'ingredients' => $itemData['ingredients'] ?? null,
                        'prep_time' => $itemData['prep_time'] ?? 15,
                    ]);
                }
            }
        }
    }

    private function getMenuItemsForCategory($categoryName, $restaurantName)
    {
        $menuItems = [
            'Appetizers' => [
                [
                    'name' => 'Garlic Bread',
                    'description' => 'Fresh baked bread with garlic butter and herbs',
                    'price' => 4.99,
                    'is_featured' => true,
                    'ingredients' => 'Bread, garlic, butter, herbs',
                    'prep_time' => 8,
                ],
                [
                    'name' => 'Mozzarella Sticks',
                    'description' => 'Crispy breaded mozzarella with marinara sauce',
                    'price' => 6.99,
                    'is_featured' => true,
                    'ingredients' => 'Mozzarella, breadcrumbs, marinara sauce',
                    'prep_time' => 10,
                ],
            ],
            'Main Courses' => [
                [
                    'name' => 'Margherita Pizza',
                    'description' => 'Classic pizza with tomato sauce, mozzarella, and fresh basil',
                    'price' => 12.99,
                    'is_featured' => true,
                    'ingredients' => 'Pizza dough, tomato sauce, mozzarella, basil',
                    'prep_time' => 15,
                ],
                [
                    'name' => 'Pepperoni Pizza',
                    'description' => 'Traditional pizza topped with pepperoni and cheese',
                    'price' => 14.99,
                    'is_featured' => true,
                    'ingredients' => 'Pizza dough, tomato sauce, mozzarella, pepperoni',
                    'prep_time' => 15,
                ],
            ],
            'Beverages' => [
                [
                    'name' => 'Coca Cola',
                    'description' => 'Classic refreshing cola drink',
                    'price' => 2.99,
                    'is_featured' => false,
                    'ingredients' => 'Carbonated water, sugar, caramel color',
                    'prep_time' => 1,
                ],
                [
                    'name' => 'Fresh Orange Juice',
                    'description' => 'Freshly squeezed orange juice',
                    'price' => 3.99,
                    'is_featured' => true,
                    'ingredients' => 'Fresh oranges',
                    'prep_time' => 3,
                ],
            ],
        ];

        // Customize menu items based on restaurant type
        if ($restaurantName === 'Burger Barn') {
            $menuItems['Main Courses'] = [
                [
                    'name' => 'Classic Cheeseburger',
                    'description' => 'Juicy beef patty with cheese, lettuce, tomato, and onion',
                    'price' => 9.99,
                    'is_featured' => true,
                    'ingredients' => 'Beef patty, cheese, lettuce, tomato, onion, bun',
                    'prep_time' => 12,
                ],
                [
                    'name' => 'BBQ Bacon Burger',
                    'description' => 'Beef patty with BBQ sauce, crispy bacon, and cheddar cheese',
                    'price' => 11.99,
                    'is_featured' => true,
                    'ingredients' => 'Beef patty, BBQ sauce, bacon, cheddar cheese, bun',
                    'prep_time' => 15,
                ],
            ];
        } elseif ($restaurantName === 'Sushi Zen') {
            $menuItems['Main Courses'] = [
                [
                    'name' => 'California Roll',
                    'description' => 'Crab, avocado, and cucumber roll with sesame seeds',
                    'price' => 8.99,
                    'is_featured' => true,
                    'ingredients' => 'Sushi rice, crab, avocado, cucumber, nori',
                    'prep_time' => 10,
                ],
                [
                    'name' => 'Salmon Nigiri',
                    'description' => 'Fresh salmon over seasoned sushi rice',
                    'price' => 12.99,
                    'is_featured' => true,
                    'ingredients' => 'Fresh salmon, sushi rice, wasabi',
                    'prep_time' => 8,
                ],
            ];
        } elseif ($restaurantName === 'Taco Fiesta') {
            $menuItems['Main Courses'] = [
                [
                    'name' => 'Beef Tacos',
                    'description' => 'Three soft tacos with seasoned beef, lettuce, and cheese',
                    'price' => 7.99,
                    'is_featured' => true,
                    'ingredients' => 'Tortillas, seasoned beef, lettuce, cheese, salsa',
                    'prep_time' => 8,
                ],
                [
                    'name' => 'Chicken Burrito',
                    'description' => 'Large burrito with grilled chicken, rice, beans, and cheese',
                    'price' => 9.99,
                    'is_featured' => true,
                    'ingredients' => 'Tortilla, grilled chicken, rice, beans, cheese, salsa',
                    'prep_time' => 12,
                ],
            ];
        } elseif ($restaurantName === 'Noodle House') {
            $menuItems['Main Courses'] = [
                [
                    'name' => 'Chicken Lo Mein',
                    'description' => 'Stir-fried noodles with chicken and vegetables',
                    'price' => 10.99,
                    'is_featured' => true,
                    'ingredients' => 'Egg noodles, chicken, vegetables, soy sauce',
                    'prep_time' => 12,
                ],
                [
                    'name' => 'Beef Chow Mein',
                    'description' => 'Crispy noodles with beef and mixed vegetables',
                    'price' => 11.99,
                    'is_featured' => true,
                    'ingredients' => 'Crispy noodles, beef, vegetables, oyster sauce',
                    'prep_time' => 15,
                ],
            ];
        }

        return $menuItems[$categoryName] ?? [];
    }
}
