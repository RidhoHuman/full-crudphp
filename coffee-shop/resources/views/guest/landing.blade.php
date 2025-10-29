@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative h-screen bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative container mx-auto px-4 h-full flex flex-col justify-center items-center text-center text-white">
        <h1 class="text-5xl md:text-7xl font-bold mb-6">Welcome to Coffee Shop</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl">
            Experience the finest coffee and delicious treats in a cozy atmosphere
        </p>
        <a href="{{ route('auth.google') }}" class="bg-white text-coffee-800 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition flex items-center space-x-3 shadow-lg">
            <svg class="w-6 h-6" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span>Login with Google</span>
        </a>
    </div>
</div>

<!-- Promo Slider -->
<div class="bg-white py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-coffee-800">Special Promotions</h2>
        
        <div id="promo-slider" class="relative max-w-4xl mx-auto">
            @foreach($promos as $index => $promo)
            <div class="promo-slide {{ $index > 0 ? 'hidden' : '' }} transition-all duration-500">
                <div class="bg-gradient-to-r from-coffee-600 to-coffee-800 rounded-2xl overflow-hidden shadow-xl">
                    <div class="p-8 md:p-12 text-white text-center">
                        <h3 class="text-3xl font-bold mb-4">{{ $promo->title }}</h3>
                        <p class="text-xl mb-6">{{ $promo->description }}</p>
                        <div class="inline-block bg-yellow-400 text-coffee-900 px-6 py-3 rounded-full text-2xl font-bold">
                            {{ $promo->discount_percentage }}% OFF
                        </div>
                        <p class="mt-4 text-coffee-200">Valid until {{ $promo->valid_until->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Best Sellers -->
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-coffee-800">Best Sellers</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($bestSellers as $product)
            <div class="card">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="badge bg-yellow-100 text-yellow-800">⭐ Best Seller</span>
                        <span class="text-coffee-700 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 80) }}</p>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="flex text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product->rating_avg))
                                    ⭐
                                @endif
                            @endfor
                        </div>
                        <span class="text-gray-600 text-sm">({{ $product->total_reviews }} reviews)</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Categories -->
<div class="bg-white py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-coffee-800">Our Categories</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center p-8 bg-coffee-50 rounded-xl hover:shadow-lg transition">
                <div class="text-6xl mb-4">☕</div>
                <h3 class="text-2xl font-bold text-coffee-800">Coffee</h3>
                <p class="text-gray-600 mt-2">Premium coffee beverages</p>
            </div>
            
            <div class="text-center p-8 bg-coffee-50 rounded-xl hover:shadow-lg transition">
                <div class="text-6xl mb-4">🥤</div>
                <h3 class="text-2xl font-bold text-coffee-800">Non-Coffee</h3>
                <p class="text-gray-600 mt-2">Refreshing drinks</p>
            </div>
            
            <div class="text-center p-8 bg-coffee-50 rounded-xl hover:shadow-lg transition">
                <div class="text-6xl mb-4">🍰</div>
                <h3 class="text-2xl font-bold text-coffee-800">Food</h3>
                <p class="text-gray-600 mt-2">Delicious treats</p>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
