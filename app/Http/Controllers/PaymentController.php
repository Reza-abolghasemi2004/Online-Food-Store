<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->where('status','pending')->get();
        return view('payments.index', compact('orders'));
    }

    public function pay(Order $order)
    {
        $this->authorize('update', $order); // مطمئن شدن از مالکیت سفارش

        // اینجا می‌توان gateway پرداخت یا تست ساده را اضافه کرد
        $order->update(['status'=>'paid']);

        return redirect()->route('payments.index')->with('success','پرداخت با موفقیت انجام شد.');
    }
}
