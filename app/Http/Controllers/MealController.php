<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index($restaurant_id)
    {
        $restaurant = Restaurant::findOrFail($restaurant_id);

        $meals = Meal::where('restaurant_id', $restaurant_id)->get();

        return view('meals.index', compact('restaurant', 'meals'));
    }

    public function show($id)
    {
        $meal = Meal::findOrFail($id);

        return view('meals.show', compact('meal'));
    }
}
