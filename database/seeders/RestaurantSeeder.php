<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run()
    {
        Restaurant::create([
            'name' => 'Pizza Palace',
            'slug' => 'pizza-palace',
            'description' => 'Best pizza in town',
            'address' => '123 Main St',
            'phone' => '123-456-7890',
            'image' => 'pizza.jpg',
        ]);

        Restaurant::create([
            'name' => 'Sushi World',
            'slug' => 'sushi-world',
            'description' => 'Fresh sushi every day',
            'address' => '456 Sushi St',
            'phone' => '987-654-3210',
            'image' => 'sushi.jpg',
        ]);

        Restaurant::create([
            'name' => 'Burger Town',
            'slug' => 'burger-town',
            'description' => 'Juicy burgers and fries',
            'address' => '789 Burger Ave',
            'phone' => '555-555-5555',
            'image' => 'burger.jpg',
        ]);
    }
}
