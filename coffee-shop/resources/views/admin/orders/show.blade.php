@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-coffee-700 hover:underline">← Back to Orders</a>
</div>

<h1 class="text-3xl font-bold mb-8 text-coffee-800">Order Details</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Information -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Order Information</h2>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Order Number</p>
                    <p class="font-bold text-lg">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Order Date</p>
                    <p class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Order Type</p>
                    <p class="font-semibold">{{ ucfirst($order->order_type) }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Payment Method</p>
                    <p class="font-semibold">{{ $order->payment_method }}</p>
                </div>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Customer Information</h2>
            
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Name</p>
                    <p class="font-semibold">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Phone</p>
                    <p class="font-semibold">{{ $order->customer_phone }}</p>
                </div>
                @if($order->order_type === 'dinein')
                <div>
                    <p class="text-gray-600 text-sm">Table Number</p>
                    <p class="font-semibold">Table {{ $order->table_number }}</p>
                </div>
                @else
                <div>
                    <p class="text-gray-600 text-sm">Delivery Address</p>
                    <p class="font-semibold">{{ $order->customer_address }}</p>
                </div>
                @endif
                @if($order->notes)
                <div>
                    <p class="text-gray-600 text-sm">Notes</p>
                    <p class="font-semibold">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Order Items</h2>
            
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                <div class="flex items-center space-x-4 pb-4 border-b last:border-0">
                    <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded">
                    <div class="flex-1">
                        <p class="font-semibold">{{ $item->product->name }}</p>
                        <p class="text-gray-600 text-sm">Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-coffee-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
            
            <div class="border-t mt-4 pt-4">
                <div class="flex justify-between text-xl">
                    <span class="font-bold">Total:</span>
                    <span class="font-bold text-coffee-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Status Management -->
    <div class="lg:col-span-1">
        <!-- Payment Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Payment Status</h2>
            
            <form action="{{ route('admin.orders.payment-status', $order->id) }}" method="POST">
                @csrf
                <select name="payment_status" class="input-field mb-4">
                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                <button type="submit" class="btn-primary w-full">Update Payment Status</button>
            </form>
        </div>
        
        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Order Status</h2>
            
            <form action="{{ route('admin.orders.order-status', $order->id) }}" method="POST">
                @csrf
                <select name="order_status" class="input-field mb-4">
                    <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="ready" {{ $order->order_status === 'ready' ? 'selected' : '' }}>Ready</option>
                    <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn-primary w-full">Update Order Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
