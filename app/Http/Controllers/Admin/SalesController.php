<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->subDays(29)->toDateString());
        $to = $request->input('to', now()->toDateString());

        $baseQuery = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $totalSales = (clone $baseQuery)->sum('total');
        $totalOrders = (clone $baseQuery)->count();
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        $dailySales = (clone $baseQuery)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as orders'))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $paymentBreakdown = (clone $baseQuery)
            ->select('payment', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('payment')
            ->get();

        $topMedicines = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to)
            ->select('order_items.name', DB::raw('SUM(order_items.qty) as sold'), DB::raw('SUM(order_items.price * order_items.qty) as revenue'))
            ->groupBy('order_items.name')
            ->orderByDesc('sold')
            ->limit(10)
            ->get();

        return view('admin.sales.index', compact(
            'from', 'to', 'totalSales', 'totalOrders', 'avgOrderValue',
            'dailySales', 'paymentBreakdown', 'topMedicines'
        ));
    }
}
