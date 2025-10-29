@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <!-- Success Message -->
        <div class="bg-white rounded-lg shadow-md p-8 text-center mb-8">
            <div class="text-6xl mb-4">✅</div>
            <h1 class="text-4xl font-bold text-green-600 mb-4">Order Placed Successfully!</h1>
            <p class="text-gray-600 text-lg">Thank you for your order. We'll prepare it with love!</p>
        </div>
        
        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-bold mb-6 text-coffee-800">Order Details</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600">Order Number</p>
                    <p class="font-bold text-lg">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Order Type</p>
                    <p class="font-bold text-lg">
                        {{ $order->order_type === 'takeaway' ? '🛍️ Take Away' : '🍽️ Dine In' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-600">Payment Method</p>
                    <p class="font-bold text-lg">{{ $order->payment_method }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Payment Status</p>
                    <span class="badge badge-warning">{{ ucfirst($order->payment_status) }}</span>
                </div>
            </div>
            
            <div class="border-t pt-6">
                <h3 class="font-bold text-lg mb-4">Items Ordered</h3>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                    <div class="flex justify-between">
                        <span class="text-gray-700">{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                
                <div class="border-t mt-4 pt-4">
                    <div class="flex justify-between text-xl">
                        <span class="font-bold">Total Payment:</span>
                        <span class="font-bold text-coffee-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Instructions -->
        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-8 mb-8">
            <h2 class="text-2xl font-bold mb-4 text-yellow-800">Payment Instructions</h2>
            
            @if(in_array($order->payment_method, ['BCA', 'Mandiri', 'BNI']))
            <div class="space-y-3">
                <p class="font-semibold">Please transfer to:</p>
                <div class="bg-white p-4 rounded-lg">
                    <p class="font-bold text-lg">{{ $order->payment_method }}</p>
                    <p class="text-2xl font-mono font-bold text-coffee-700">
                        @if($order->payment_method === 'BCA')
                            1234567890
                        @elseif($order->payment_method === 'Mandiri')
                            0987654321
                        @else
                            5555666677
                        @endif
                    </p>
                    <p class="text-gray-600">a/n Coffee Shop</p>
                </div>
                <p class="text-sm text-gray-600">
                    Amount: <span class="font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </p>
                <p class="text-sm text-gray-600">
                    Please complete payment within 24 hours to avoid order cancellation.
                </p>
            </div>
            @else
            <div class="space-y-3">
                <p class="font-semibold">Please pay using {{ $order->payment_method }}:</p>
                <div class="bg-white p-6 rounded-lg text-center">
                    <div class="text-6xl mb-4">📱</div>
                    <p class="text-gray-600">Open your {{ $order->payment_method }} app and scan the QR code</p>
                    <p class="text-sm text-gray-500 mt-2">(QR Code will be sent to your email)</p>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('home') }}" class="btn-secondary flex-1 text-center">
                Back to Home
            </a>
            <a href="{{ route('orders.my') }}" class="btn-primary flex-1 text-center">
                View My Orders
            </a>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
