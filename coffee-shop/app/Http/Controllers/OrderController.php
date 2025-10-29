<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function success($id)
    {
        $order = Order::with('orderItems.product')
                     ->where('id', $id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();
        
        return view('user.order-success', compact('order'));
    }
    
    public function myOrders()
    {
        $orders = Order::with('orderItems.product')
                      ->where('user_id', Auth::id())
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);
        
        return view('user.my-orders', compact('orders'));
    }
    
    public function show($id)
    {
        $order = Order::with('orderItems.product')
                     ->where('id', $id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();
        
        return view('user.order-detail', compact('order'));
    }
}
