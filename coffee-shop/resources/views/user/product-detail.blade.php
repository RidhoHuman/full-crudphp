@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <a href="{{ route('home') }}" class="text-coffee-700 hover:underline">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="text-coffee-700 hover:underline">{{ $product->category->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">{{ $product->name }}</span>
    </nav>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12">
        <!-- Product Image -->
        <div>
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg shadow-lg">
        </div>
        
        <!-- Product Info -->
        <div>
            @if($product->is_bestseller)
            <span class="badge bg-yellow-100 text-yellow-800 mb-4">⭐ Best Seller</span>
            @endif
            
            <h1 class="text-4xl font-bold mb-4 text-coffee-800">{{ $product->name }}</h1>
            
            <div class="flex items-center space-x-4 mb-6">
                <div class="flex text-yellow-400 text-2xl">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($product->rating_avg))
                            ⭐
                        @endif
                    @endfor
                </div>
                <span class="text-gray-600 text-lg">{{ number_format($product->rating_avg, 1) }} ({{ $product->total_reviews }} reviews)</span>
            </div>
            
            <p class="text-gray-700 text-lg mb-6 leading-relaxed">{{ $product->description }}</p>
            
            <div class="bg-coffee-50 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-700 text-lg">Price:</span>
                    <span class="text-coffee-700 font-bold text-3xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 text-lg">Stock:</span>
                    @if($product->isInStock())
                        <span class="text-green-600 font-semibold">{{ $product->stock }} available</span>
                    @else
                        <span class="text-red-600 font-semibold">Out of Stock</span>
                    @endif
                </div>
            </div>
            
            @if($product->isInStock())
            <div class="flex items-center space-x-4 mb-6">
                <label class="text-gray-700 font-semibold">Quantity:</label>
                <div class="flex items-center space-x-2">
                    <button onclick="decreaseQty()" class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 text-center border border-gray-300 rounded-lg py-2">
                    <button onclick="increaseQty()" class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">+</button>
                </div>
            </div>
            
            <button onclick="addToCartWithQty({{ $product->id }})" class="btn-primary w-full text-xl py-4">
                Add to Cart
            </button>
            @else
            <button disabled class="btn-secondary w-full text-xl py-4 opacity-50 cursor-not-allowed">
                Out of Stock
            </button>
            @endif
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-3xl font-bold mb-6 text-coffee-800">Customer Reviews</h2>
        
        @if($reviews->isEmpty())
        <p class="text-gray-600 text-center py-8">No reviews yet. Be the first to review this product!</p>
        @else
        <div class="space-y-6">
            @foreach($reviews as $review)
            <div class="border-b border-gray-200 pb-6 last:border-0">
                <div class="flex items-start space-x-4">
                    <img src="{{ $review->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($review->user->name) }}" 
                         alt="{{ $review->user->name }}" 
                         class="w-12 h-12 rounded-full">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-bold text-lg">{{ $review->user->name }}</h4>
                            <span class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        
                        <div class="flex text-yellow-400 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        
                        <p class="text-gray-700">{{ $review->comment }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>
</div>

@include('partials.footer')

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    const current = parseInt(input.value);
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}

function addToCartWithQty(productId) {
    const quantity = parseInt(document.getElementById('quantity').value);
    addToCart(productId, quantity);
}
</script>
@endsection
