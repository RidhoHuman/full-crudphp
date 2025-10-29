@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-8 text-coffee-800">Orders Management</h1>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-4">
        <div>
            <label class="block text-sm font-semibold mb-2">Order Status</label>
            <select name="status" class="input-field">
                <option value="all">All Status</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-semibold mb-2">Payment Status</label>
            <select name="payment_status" class="input-field">
                <option value="all">All Status</option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
        
        <div class="flex items-end">
            <button type="submit" class="btn-primary">Filter</button>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4">Order Number</th>
                    <th class="text-left py-3 px-4">Customer</th>
                    <th class="text-left py-3 px-4">Type</th>
                    <th class="text-left py-3 px-4">Total</th>
                    <th class="text-left py-3 px-4">Payment</th>
                    <th class="text-left py-3 px-4">Status</th>
                    <th class="text-left py-3 px-4">Date</th>
                    <th class="text-left py-3 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4 font-semibold">{{ $order->order_number }}</td>
                    <td class="py-3 px-4">{{ $order->user->name }}</td>
                    <td class="py-3 px-4">
                        <span class="badge {{ $order->order_type === 'dinein' ? 'badge-success' : 'badge-info' }}">
                            {{ ucfirst($order->order_type) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : ($order->payment_status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="badge {{ $order->order_status === 'completed' ? 'badge-success' : ($order->order_status === 'cancelled' ? 'badge-danger' : 'badge-info') }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-coffee-700 hover:underline">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
