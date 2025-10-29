@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('orders.my') }}" class="text-coffee-700 hover:underline">← Back to My Orders</a>
    </div>
    
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">Order Details</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4">Order Information</h2>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-gray-600">Order Number</p>
                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Order Date</p>
                        <p class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Order Type</p>
                        <p class="font-semibold">{{ ucfirst($order->order_type) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Payment Method</p>
                        <p class="font-semibold">{{ $order->payment_method }}</p>
                    </div>
                </div>
                
                <div class="flex gap-2">
                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                    <span class="badge {{ $order->order_status === 'completed' ? 'badge-success' : 'badge-info' }}">
                        Order: {{ ucfirst($order->order_status) }}
                    </span>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4">Order Items</h2>
                
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center space-x-4 pb-4 border-b last:border-0">
                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded">
                        <div class="flex-1">
                            <p class="font-semibold text-lg">{{ $item->product->name }}</p>
                            <p class="text-gray-600">Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-xl text-coffee-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
                
                <div class="border-t mt-4 pt-4">
                    <div class="flex justify-between text-2xl">
                        <span class="font-bold">Total:</span>
                        <span class="font-bold text-coffee-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4">Actions</h2>
                
                @if($order->order_status === 'completed')
                    @php
                        $hasReviewed = $order->reviews()->where('user_id', auth()->id())->exists();
                    @endphp
                    @if(!$hasReviewed)
                    <a href="{{ route('reviews.create', $order->id) }}" class="btn-primary w-full text-center block mb-3">
                        Leave Review
                    </a>
                    @else
                    <p class="text-green-600 mb-3">✓ You have reviewed this order</p>
                    @endif
                @endif
                
                <a href="{{ route('orders.my') }}" class="btn-secondary w-full text-center block">
                    Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
