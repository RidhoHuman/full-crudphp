@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">Checkout</h1>
    
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-6 text-coffee-800">Customer Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" 
                                   class="input-field @error('customer_name') border-red-500 @enderror" required>
                            @error('customer_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Phone Number *</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" 
                                   class="input-field @error('customer_phone') border-red-500 @enderror" required>
                            @error('customer_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        @if($orderType === 'dinein')
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Table Number *</label>
                            <select name="table_number" class="input-field @error('table_number') border-red-500 @enderror" required>
                                <option value="">Select Table</option>
                                @for($i = 1; $i <= 20; $i++)
                                <option value="{{ $i }}" {{ old('table_number') == $i ? 'selected' : '' }}>Table {{ $i }}</option>
                                @endfor
                            </select>
                            @error('table_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        @else
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Delivery Address *</label>
                            <textarea name="customer_address" rows="3" 
                                      class="input-field @error('customer_address') border-red-500 @enderror" required>{{ old('customer_address', $user->address) }}</textarea>
                            @error('customer_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Notes (Optional)</label>
                            <textarea name="notes" rows="2" class="input-field" placeholder="Any special requests?">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-6 text-coffee-800">Payment Method</h2>
                    
                    <div class="space-y-4">
                        <!-- Bank Transfer -->
                        <div class="border-2 border-gray-200 rounded-lg p-4">
                            <h3 class="font-bold text-lg mb-3">Bank Transfer</h3>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="BCA" class="w-4 h-4" required>
                                    <span class="flex-1">BCA - 1234567890 (Coffee Shop)</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="Mandiri" class="w-4 h-4">
                                    <span class="flex-1">Mandiri - 0987654321 (Coffee Shop)</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="BNI" class="w-4 h-4">
                                    <span class="flex-1">BNI - 5555666677 (Coffee Shop)</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- E-Wallet -->
                        <div class="border-2 border-gray-200 rounded-lg p-4">
                            <h3 class="font-bold text-lg mb-3">E-Wallet</h3>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="GoPay" class="w-4 h-4">
                                    <span class="flex-1">GoPay</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="OVO" class="w-4 h-4">
                                    <span class="flex-1">OVO</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="Dana" class="w-4 h-4">
                                    <span class="flex-1">Dana</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="ShopeePay" class="w-4 h-4">
                                    <span class="flex-1">ShopeePay</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    @error('payment_method')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Terms -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox" name="terms" id="terms-checkbox" class="w-5 h-5 mt-1" required>
                        <span class="text-gray-700">
                            I agree to the <a href="#" class="text-coffee-700 hover:underline">Terms and Conditions</a> 
                            and <a href="#" class="text-coffee-700 hover:underline">Privacy Policy</a>
                        </span>
                    </label>
                    @error('terms')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-2xl font-bold mb-6 text-coffee-800">Order Summary</h2>
                    
                    <div class="space-y-3 mb-6">
                        @foreach($carts as $cart)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-700">{{ $cart->product->name }} x{{ $cart->quantity }}</span>
                            <span class="font-semibold">Rp {{ number_format($cart->getSubtotal(), 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="border-t pt-4 space-y-2 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-700">Subtotal:</span>
                            <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Tax (10%):</span>
                            <span class="font-semibold">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t pt-2">
                            <div class="flex justify-between text-xl">
                                <span class="font-bold">Total:</span>
                                <span class="font-bold text-coffee-700">Rp {{ number_format($total * 1.1, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4 p-3 bg-coffee-50 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <strong>Order Type:</strong> 
                            <span class="badge {{ $orderType === 'takeaway' ? 'badge-info' : 'badge-success' }}">
                                {{ $orderType === 'takeaway' ? '🛍️ Take Away' : '🍽️ Dine In' }}
                            </span>
                        </p>
                    </div>
                    
                    <button type="submit" id="place-order-btn" class="btn-primary w-full text-lg py-4" disabled>
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@include('partials.footer')

<script>
document.getElementById('terms-checkbox').addEventListener('change', function() {
    document.getElementById('place-order-btn').disabled = !this.checked;
});
</script>
@endsection
