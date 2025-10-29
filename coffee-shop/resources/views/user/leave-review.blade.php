@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-4xl font-bold mb-8 text-coffee-800">Leave a Review</h1>
        
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="mb-6 pb-6 border-b">
                <p class="text-gray-600 mb-2">Order Number</p>
                <p class="font-bold text-lg">{{ $order->order_number }}</p>
            </div>
            
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                
                <!-- Select Product -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-3">Select Product to Review *</label>
                    <div class="space-y-3">
                        @foreach($order->orderItems as $item)
                        <label class="flex items-center space-x-4 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-coffee-500 transition">
                            <input type="radio" name="product_id" value="{{ $item->product_id }}" class="w-5 h-5" required>
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <p class="font-semibold">{{ $item->product->name }}</p>
                                <p class="text-gray-600 text-sm">Qty: {{ $item->quantity }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('product_id')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Rating -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-3">Rating *</label>
                    <div class="star-rating flex space-x-2 text-4xl">
                        <span class="star cursor-pointer" data-rating="1">☆</span>
                        <span class="star cursor-pointer" data-rating="2">☆</span>
                        <span class="star cursor-pointer" data-rating="3">☆</span>
                        <span class="star cursor-pointer" data-rating="4">☆</span>
                        <span class="star cursor-pointer" data-rating="5">☆</span>
                    </div>
                    <input type="hidden" name="rating" id="rating-input" required>
                    @error('rating')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Comment -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-3">Your Review * (min. 10 characters)</label>
                    <textarea name="comment" rows="5" 
                              class="input-field @error('comment') border-red-500 @enderror" 
                              placeholder="Share your experience with this product..." 
                              required>{{ old('comment') }}</textarea>
                    @error('comment')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Submit -->
                <div class="flex space-x-4">
                    <button type="submit" class="btn-primary flex-1">Submit Review</button>
                    <a href="{{ route('orders.my') }}" class="btn-secondary flex-1 text-center">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@include('partials.footer')

<script>
document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.dataset.rating;
        document.getElementById('rating-input').value = rating;
        
        document.querySelectorAll('.star').forEach((s, index) => {
            if (index < rating) {
                s.textContent = '⭐';
                s.classList.add('filled');
            } else {
                s.textContent = '☆';
                s.classList.remove('filled');
            }
        });
    });
});
</script>
@endsection
