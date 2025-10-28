<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // ✅ حفظ طلب جديد
    public function store(Request $request, $meal_id)
    {
        $meal = Meal::findOrFail($meal_id);

        $quantity = $request->input('quantity', 1); // افتراضي 1
        $total_price = $meal->price * $quantity;

        $order = Order::create([
            'user_id' => Auth::id(),
            'restaurant_id' => $meal->restaurant_id,
            'meal_id' => $meal->id,
            'quantity' => $quantity,
            'total_price' => $total_price,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    // ✅ عرض جميع الطلبات للمستخدم (لو حاب)
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('meal', 'restaurant')->get();
        return view('orders.index', compact('orders'));
    }
    /**
 * تحديث حالة الطلب (مثال: pending -> preparing -> delivered)
 */
public function updateStatus(Request $request, $id)
{
    // جلب الطلب والتأكد أنه موجود
    $order = Order::findOrFail($id);

    // تأكد أن هذا الطلب يخص المستخدم الحالي (أمان)
    if ($order->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    // تأكد من أن الحالة المرسلة منطقية
    $request->validate([
        'status' => 'required|in:pending,preparing,delivered,completed,cancelled'
    ]);

    // حدّث الحقل
    $order->status = $request->input('status');
    $order->save();

    return redirect()->route('orders.index')->with('success', 'Order status updated successfully!');
}
/**
 * حذف طلب
 */
public function destroy($id)
{
    $order = \App\Models\Order::findOrFail($id);

    // تأكيد أن المستخدم هو صاحب الطلب (أمان)
    if ($order->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $order->delete();

    return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
}


}
