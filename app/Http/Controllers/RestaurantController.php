<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $restaurants = Restaurant::all();
        return view('restaurants.index', compact('restaurants'));
    }

    public function show($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        return view('restaurants.show', compact('restaurant'));
    }

    public function create()
    {
        return view('restaurants.create');
    }


public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'address' => 'nullable|string',
        'phone' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $filename = $request->image->getClientOriginalName();
        $request->image->move(public_path('images/restaurants'), $filename);
        $data['image'] = $filename;
    }

    $data['slug'] = \Str::slug($data['name']);

    Restaurant::create($data);

    return redirect()->route('restaurants.index')->with('success', 'Restaurant added successfully!');
    }

    public function menu($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $menu = $restaurant->menus;
        return view('restaurants.menu', compact('restaurant', 'menu'));
    }

}
