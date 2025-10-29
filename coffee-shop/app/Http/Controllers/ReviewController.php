<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create($orderId)
    {
        $order = Order::with('orderItems.product')
                     ->where('id', $orderId)
                     ->where('user_id', Auth::id())
                     ->where('order_status', 'completed')
                     ->firstOrFail();
        
        return view('user.leave-review', compact('order'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);
        
        $order = Order::where('id', $validated['order_id'])
                     ->where('user_id', Auth::id())
                     ->where('order_status', 'completed')
                     ->firstOrFail();
        
        // Check if user ordered this product
        $orderItem = OrderItem::where('order_id', $order->id)
                             ->where('product_id', $validated['product_id'])
                             ->firstOrFail();
        
        // Check if already reviewed
        $existingReview = Review::where('order_id', $order->id)
                               ->where('product_id', $validated['product_id'])
                               ->where('user_id', Auth::id())
                               ->first();
        
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this product for this order.');
        }
        
        Review::create([
            'product_id' => $validated['product_id'],
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);
        
        return redirect()->route('orders.my')
                       ->with('success', 'Review submitted successfully!');
    }
}
