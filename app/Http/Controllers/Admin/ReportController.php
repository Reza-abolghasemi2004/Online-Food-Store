<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // گزارش سفارش‌ها بر اساس وضعیت
    public function ordersByStatus()
    {
        $report = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return view('admin.reports.orders', compact('report'));
    }

    // غذاهای پرطرفدار
    public function topMenus()
    {
        $report = DB::table('menus')
            ->join('order_items', 'menus.id', '=', 'order_items.menu_id')
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('admin.reports.top_menus', compact('report'));
    }

    // جمع‌بندی پرداخت‌ها
    public function paymentsSummary()
    {
        $report = Order::select(
            DB::raw('SUM(total_payable) as total_income'),
            DB::raw('COUNT(*) as total_orders')
        )
            ->where('status','paid')
            ->first();

        return view('admin.reports.payments', compact('report'));
    }
}
