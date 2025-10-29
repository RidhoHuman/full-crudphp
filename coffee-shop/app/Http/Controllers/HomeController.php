<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('stock', '>', 0);
        
        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->orderBy('is_bestseller', 'desc')
                         ->orderBy('rating_avg', 'desc')
                         ->paginate(12);
        
        $categories = Category::all();
        
        // Get order type from session
        $orderType = session('order_type', 'takeaway');
        
        return view('user.home', compact('products', 'categories', 'orderType'));
    }
    
    public function setOrderType(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:takeaway,dinein'
        ]);
        
        session(['order_type' => $request->order_type]);
        
        return response()->json(['success' => true]);
    }
}
