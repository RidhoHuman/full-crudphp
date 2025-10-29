@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">Promotions</h1>
    
    <!-- Active Promos -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold mb-6 text-coffee-700">Active Promotions</h2>
        
        @if($activePromos->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <p class="text-gray-600">No active promotions at the moment.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($activePromos as $promo)
            <div class="card">
                <div class="relative">
                    <img src="{{ $promo->image }}" alt="{{ $promo->title }}" class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-yellow-400 text-coffee-900 px-4 py-2 rounded-full font-bold text-lg">
                        {{ $promo->discount_percentage }}% OFF
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $promo->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $promo->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="badge badge-success">Active</span>
                        <span class="text-sm text-gray-600">Until {{ $promo->valid_until->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    
    <!-- Expired Promos -->
    @if($expiredPromos->isNotEmpty())
    <div>
        <h2 class="text-2xl font-bold mb-6 text-gray-600">Past Promotions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($expiredPromos as $promo)
            <div class="card opacity-60">
                <div class="relative">
                    <img src="{{ $promo->image }}" alt="{{ $promo->title }}" class="w-full h-48 object-cover grayscale">
                    <div class="absolute top-4 right-4 bg-gray-400 text-white px-4 py-2 rounded-full font-bold text-lg">
                        {{ $promo->discount_percentage }}% OFF
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $promo->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $promo->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="badge badge-danger">Expired</span>
                        <span class="text-sm text-gray-600">Ended {{ $promo->valid_until->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@include('partials.footer')
@endsection
