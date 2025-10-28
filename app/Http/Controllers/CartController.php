<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Meal;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())
                    ->with('meal')
                    ->get();

        return view('cart.index', compact('carts'));
    }

    public function store(Request $request, $meal_id)
{
    $meal = \App\Models\Meal::findOrFail($meal_id);
    $quantity = (int) ($request->input('quantity', 1));

    $cart = \App\Models\Cart::where('user_id', auth()->id())
                ->where('meal_id', $meal_id)
                ->first();

    if ($cart) {
        $cart->quantity += $quantity;
        $cart->total_price = $cart->quantity * $meal->price;
        $cart->save();
    } else {
        \App\Models\Cart::create([
            'user_id' => auth()->id(),
            'meal_id' => $meal_id,
            'quantity' => $quantity,
            'total_price' => $quantity * $meal->price,
        ]);
    }

    $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();

    return response()->json([
        'success' => true,
        'cart_count' => Cart::where('user_id', auth()->id())->count()

    ]);
}
    public function destroy($cart_id)
    {
        $cart = Cart::findOrFail($cart_id);
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
