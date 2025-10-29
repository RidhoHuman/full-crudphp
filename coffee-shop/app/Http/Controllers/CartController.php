<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())
                    ->with('product')
                    ->get();
        
        $total = $carts->sum(function($cart) {
            return $cart->getSubtotal();
        });
        
        $orderType = session('order_type', 'takeaway');
        
        return view('user.cart', compact('carts', 'total', 'orderType'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ]);
        }
        
        $cart = Cart::where('user_id', Auth::id())
                   ->where('product_id', $request->product_id)
                   ->first();
        
        if ($cart) {
            $newQuantity = $cart->quantity + ($request->quantity ?? 1);
            
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock'
                ]);
            }
            
            $cart->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity ?? 1
            ]);
        }
        
        return response()->json(['success' => true]);
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cart = Cart::where('id', $request->cart_id)
                   ->where('user_id', Auth::id())
                   ->firstOrFail();
        
        if ($cart->product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ]);
        }
        
        $cart->update(['quantity' => $request->quantity]);
        
        return response()->json(['success' => true]);
    }
    
    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id'
        ]);
        
        Cart::where('id', $request->cart_id)
           ->where('user_id', Auth::id())
           ->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function count()
    {
        $count = Cart::where('user_id', Auth::id())->sum('quantity');
        return response()->json(['count' => $count]);
    }
}
