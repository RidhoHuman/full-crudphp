@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">My Orders</h1>
    
    @if($orders->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">📦</div>
        <h2 class="text-2xl font-bold mb-4 text-gray-700">No orders yet</h2>
        <p class="text-gray-600 mb-6">Start ordering your favorite coffee!</p>
        <a href="{{ route('home') }}" class="btn-primary inline-block">Browse Menu</a>
    </div>
    @else
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 pb-4 border-b">
                <div>
                    <h3 class="font-bold text-xl text-coffee-800">{{ $order->order_number }}</h3>
                    <p class="text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="flex flex-wrap gap-2 mt-2 md:mt-0">
                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : ($order->payment_status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                    <span class="badge {{ $order->order_status === 'completed' ? 'badge-success' : ($order->order_status === 'cancelled' ? 'badge-danger' : 'badge-info') }}">
                        Order: {{ ucfirst($order->order_status) }}
                    </span>
                </div>
            </div>
            
            <div class="space-y-2 mb-4">
                @foreach($order->orderItems as $item)
                <div class="flex items-center space-x-4">
                    <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                    <div class="flex-1">
                        <p class="font-semibold">{{ $item->product->name }}</p>
                        <p class="text-gray-600 text-sm">Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-coffee-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
            
            <div class="flex flex-col md:flex-row md:items-center md:justify-between pt-4 border-t">
                <div>
                    <p class="text-gray-600">Total Payment</p>
                    <p class="font-bold text-2xl text-coffee-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
                <div class="flex flex-wrap gap-2 mt-4 md:mt-0">
                    <a href="{{ route('orders.show', $order->id) }}" class="btn-secondary">View Details</a>
                    
                    @if($order->order_status === 'completed')
                        @php
                            $hasReviewed = $order->reviews()->where('user_id', auth()->id())->exists();
                        @endphp
                        @if(!$hasReviewed)
                        <a href="{{ route('reviews.create', $order->id) }}" class="btn-primary">Leave Review</a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@include('partials.footer')
@endsection
