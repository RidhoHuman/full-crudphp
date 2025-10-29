@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-4">
                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                     alt="Avatar" 
                     class="w-16 h-16 rounded-full">
                <div>
                    <h1 class="text-2xl font-bold text-coffee-800">Welcome, {{ auth()->user()->name }}!</h1>
                    <p class="text-gray-600">What would you like to order today?</p>
                </div>
            </div>
            
            <!-- Order Type Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-1">
                <button onclick="setOrderType('takeaway')" 
                        class="px-6 py-3 rounded-lg font-semibold transition {{ $orderType === 'takeaway' ? 'bg-coffee-700 text-white' : 'text-gray-700' }}">
                    🛍️ TAKE AWAY
                </button>
                <button onclick="setOrderType('dinein')" 
                        class="px-6 py-3 rounded-lg font-semibold transition {{ $orderType === 'dinein' ? 'bg-coffee-700 text-white' : 'text-gray-700' }}">
                    🍽️ DINE IN
                </button>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filter -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h2 class="text-xl font-bold mb-4 text-coffee-800">Categories</h2>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" 
                           class="block px-4 py-2 rounded-lg {{ !request('category') || request('category') === 'all' ? 'bg-coffee-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                            All Products
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('home', ['category' => $category->slug]) }}" 
                           class="block px-4 py-2 rounded-lg {{ request('category') === $category->slug ? 'bg-coffee-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                            {{ $category->icon }} {{ $category->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
                
                <!-- Search -->
                <div class="mt-6">
                    <h2 class="text-xl font-bold mb-4 text-coffee-800">Search</h2>
                    <form action="{{ route('home') }}" method="GET">
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search products..." 
                               class="input-field">
                        <button type="submit" class="btn-primary w-full mt-2">Search</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="lg:col-span-3">
            @if($products->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <p class="text-gray-600 text-lg">No products found.</p>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="card">
                    <a href="{{ route('products.show', $product->id) }}">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    </a>
                    <div class="p-6">
                        @if($product->is_bestseller)
                        <span class="badge bg-yellow-100 text-yellow-800 mb-2">⭐ Best Seller</span>
                        @endif
                        
                        <a href="{{ route('products.show', $product->id) }}">
                            <h3 class="text-xl font-bold mb-2 hover:text-coffee-700">{{ $product->name }}</h3>
                        </a>
                        
                        <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($product->description, 60) }}</p>
                        
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="flex text-yellow-400 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($product->rating_avg))
                                        ⭐
                                    @endif
                                @endfor
                            </div>
                            <span class="text-gray-600 text-sm">({{ $product->total_reviews }})</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-coffee-700 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            
                            @if($product->isInStock())
                                <span class="text-green-600 text-sm">Stock: {{ $product->stock }}</span>
                            @else
                                <span class="text-red-600 text-sm font-semibold">Out of Stock</span>
                            @endif
                        </div>
                        
                        @if($product->isInStock())
                        <button onclick="addToCart({{ $product->id }})" class="btn-primary w-full mt-4">
                            Add to Cart
                        </button>
                        @else
                        <button disabled class="btn-secondary w-full mt-4 opacity-50 cursor-not-allowed">
                            Out of Stock
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@include('partials.footer')

<script>
function setOrderType(type) {
    fetch('{{ route('set.order.type') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ order_type: type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endsection
