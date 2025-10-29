@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">Shopping Cart</h1>
    
    @if($carts->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">🛒</div>
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Your cart is empty</h2>
        <p class="text-gray-600 mb-6">Add some delicious items to your cart!</p>
        <a href="{{ route('home') }}" class="btn-primary inline-block">Browse Menu</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4 pb-4 border-b">
                    <h2 class="text-xl font-bold">Order Type:</h2>
                    <span class="badge {{ $orderType === 'takeaway' ? 'badge-info' : 'badge-success' }}">
                        {{ $orderType === 'takeaway' ? '🛍️ Take Away' : '🍽️ Dine In' }}
                    </span>
                </div>
                
                <div class="space-y-4">
                    @foreach($carts as $cart)
                    <div class="flex items-center space-x-4 pb-4 border-b last:border-0">
                        <img src="{{ $cart->product->image }}" alt="{{ $cart->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $cart->product->name }}</h3>
                            <p class="text-coffee-700 font-semibold">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</p>
                            
                            <div class="flex items-center space-x-2 mt-2">
                                <button onclick="updateQuantity({{ $cart->id }}, {{ $cart->quantity - 1 }})" 
                                        class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300"
                                        {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                    -
                                </button>
                                <span class="px-4 py-1 border border-gray-300 rounded">{{ $cart->quantity }}</span>
                                <button onclick="updateQuantity({{ $cart->id }}, {{ $cart->quantity + 1 }})" 
                                        class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300"
                                        {{ $cart->quantity >= $cart->product->stock ? 'disabled' : '' }}>
                                    +
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <p class="font-bold text-xl text-coffee-700 mb-2">
                                Rp {{ number_format($cart->getSubtotal(), 0, ',', '.') }}
                            </p>
                            <button onclick="removeFromCart({{ $cart->id }})" class="text-red-600 hover:text-red-700 text-sm">
                                🗑️ Remove
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h2 class="text-2xl font-bold mb-6 text-coffee-800">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-700">Subtotal:</span>
                        <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700">Tax (10%):</span>
                        <span class="font-semibold">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-4">
                        <div class="flex justify-between text-xl">
                            <span class="font-bold">Total:</span>
                            <span class="font-bold text-coffee-700">Rp {{ number_format($total * 1.1, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('checkout.index') }}" class="btn-primary w-full text-center block mb-3">
                    Proceed to Checkout
                </a>
                <a href="{{ route('home') }}" class="btn-secondary w-full text-center block">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@include('partials.footer')

<script>
function updateQuantity(cartId, quantity) {
    if (quantity < 1) return;
    updateCartQuantity(cartId, quantity);
}
</script>
@endsection
