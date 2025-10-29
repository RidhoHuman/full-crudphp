<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['category', 'reviews.user'])->findOrFail($id);
        
        $reviews = $product->reviews()
                          ->with('user')
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('user.product-detail', compact('product', 'reviews'));
    }
}
