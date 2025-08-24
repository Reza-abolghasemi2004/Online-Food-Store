<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Order;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    // اعمال کد تخفیف روی سفارش
    public function apply(Request $request, Order $order)
    {
        $request->validate(['code' => 'required|string']);

        $discount = Discount::where('code', $request->code)->first();

        if(!$discount){
            return back()->with('error','کد تخفیف معتبر نیست.');
        }

        $newPrice = $order->total_price - ($order->total_price * $discount->percent / 100);
        $order->update(['total_price' => $newPrice]);

        return back()->with('success','کد تخفیف اعمال شد.');
    }
}
