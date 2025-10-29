<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');
        
        if ($request->has('status') && $request->status != 'all') {
            $query->where('order_status', $request->status);
        }
        
        if ($request->has('payment_status') && $request->payment_status != 'all') {
            $query->where('payment_status', $request->payment_status);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
    
    public function updatePaymentStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed'
        ]);
        
        $order = Order::findOrFail($id);
        $order->update(['payment_status' => $validated['payment_status']]);
        
        return back()->with('success', 'Payment status updated successfully!');
    }
    
    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:processing,ready,completed,cancelled'
        ]);
        
        $order = Order::findOrFail($id);
        $order->update(['order_status' => $validated['order_status']]);
        
        return back()->with('success', 'Order status updated successfully!');
    }
}
