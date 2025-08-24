<?php


namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // ایجاد سفارش جدید
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $total = $menu->price * $request->quantity;

        $order = Order::create([
            'user_id' => Auth::id(),
            'menu_id' => $menu->id,
            'quantity' => $request->quantity,
            'total_price' => $total,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'سفارش با موفقیت ثبت شد.');
    }
    public function index()
    {
        $orders = \App\Models\Order::with('menu')->latest()->get();
        return view('orders.index', compact('orders'));
    }
    // تایید پرداخت (فیک)
    public function confirm(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->update(['status' => 'paid']);

        return redirect()->back()->with('success', 'پرداخت با موفقیت تایید شد.');
    }


}
