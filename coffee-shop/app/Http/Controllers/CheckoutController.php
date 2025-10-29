<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())
                    ->with('product')
                    ->get();
        
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        $total = $carts->sum(function($cart) {
            return $cart->getSubtotal();
        });
        
        $orderType = session('order_type', 'takeaway');
        $user = Auth::user();
        
        return view('user.checkout', compact('carts', 'total', 'orderType', 'user'));
    }
    
    public function process(Request $request)
    {
        $orderType = session('order_type', 'takeaway');
        
        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|string',
            'terms' => 'accepted',
        ];
        
        if ($orderType === 'takeaway') {
            $rules['customer_address'] = 'required|string';
        } else {
            $rules['table_number'] = 'required|integer|min:1|max:20';
        }
        
        $validated = $request->validate($rules);
        
        $carts = Cart::where('user_id', Auth::id())
                    ->with('product')
                    ->get();
        
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        DB::beginTransaction();
        
        try {
            // Check stock availability
            foreach ($carts as $cart) {
                if ($cart->product->stock < $cart->quantity) {
                    throw new \Exception('Product ' . $cart->product->name . ' is out of stock');
                }
            }
            
            // Calculate total
            $totalPrice = $carts->sum(function($cart) {
                return $cart->getSubtotal();
            });
            
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'order_type' => $orderType,
                'total_price' => $totalPrice,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'] ?? null,
                'table_number' => $validated['table_number'] ?? null,
                'notes' => $request->notes,
            ]);
            
            // Create order items and reduce stock
            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->price,
                    'subtotal' => $cart->getSubtotal(),
                ]);
                
                // Reduce stock
                $cart->product->decrement('stock', $cart->quantity);
            }
            
            // Clear cart
            Cart::where('user_id', Auth::id())->delete();
            
            DB::commit();
            
            return redirect()->route('order.success', $order->id)
                           ->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
