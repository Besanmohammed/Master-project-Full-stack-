<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meal;

class MealSeeder extends Seeder
{
    public function run()
    {
        $restaurant_id = 1;

        $meals = [
            [
                'name' => 'Cheeseburger',
                'description' => 'Juicy cheeseburger with fresh vegetables',
                'price' => 8.99,
                'image' => 'hamburger.jpg'
            ],
            [
                'name' => 'Spaghetti Carbonara',
                'description' => 'Classic Italian pasta with creamy sauce',
                'price' => 12.50,
                'image' => 'pasta.jpg'
            ],
            [
                'name' => 'Chocolate Cake',
                'description' => 'Rich chocolate dessert',
                'price' => 6.00,
                'image' => 'dessert.jpg'
            ],
            [
                'name' => 'Pizza Margherita',
                'description' => 'Fresh pizza with tomato, mozzarella, and basil',
                'price' => 10.50,
                'image' => 'pizza1.jpg'
            ],
            [
                'name' => 'Caesar Salad',
                'description' => 'Crisp lettuce with Caesar dressing and croutons',
                'price' => 7.25,
                'image' => 'salad.jpg'
            ],
            [
                'name' => 'Sushi Platter',
                'description' => 'Assorted fresh sushi rolls',
                'price' => 15.00,
                'image' => 'sushi1.jpg'
            ],
            [
                'name' => 'Fresh Juice',
                'description' => 'Refreshing fruit juice',
                'price' => 3.50,
                'image' => 'drinks.jpg'
            ],
        ];

        foreach ($meals as $meal) {
            Meal::create(array_merge($meal, ['restaurant_id' => $restaurant_id]));
        }
    }
}
