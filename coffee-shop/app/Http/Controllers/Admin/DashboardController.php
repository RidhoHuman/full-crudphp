<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $todayRevenue = Order::whereDate('created_at', Carbon::today())
                            ->where('payment_status', 'paid')
                            ->sum('total_price');
        $pendingOrders = Order::where('payment_status', 'pending')->count();
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        
        $recentOrders = Order::with('user')
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get();
        
        return view('admin.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'pendingOrders',
            'lowStockProducts',
            'recentOrders'
        ));
    }
}
