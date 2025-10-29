@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 text-coffee-800">My Profile</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                     alt="{{ $user->name }}" 
                     class="w-32 h-32 rounded-full mx-auto mb-4">
                <h2 class="text-2xl font-bold mb-2">{{ $user->name }}</h2>
                <p class="text-gray-600 mb-4">{{ $user->email }}</p>
                <span class="badge badge-info">{{ ucfirst($user->role) }}</span>
                
                <div class="mt-6 space-y-2">
                    <a href="{{ route('orders.my') }}" class="block w-full btn-secondary text-center">
                        My Orders
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full btn-danger">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Edit Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold mb-6 text-coffee-800">Edit Profile</h2>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                   class="input-field @error('name') border-red-500 @enderror" required>
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" value="{{ $user->email }}" 
                                   class="input-field bg-gray-100" disabled>
                            <p class="text-gray-500 text-sm mt-1">Email cannot be changed</p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" 
                                   class="input-field @error('phone') border-red-500 @enderror">
                            @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Default Address</label>
                            <textarea name="address" rows="3" 
                                      class="input-field @error('address') border-red-500 @enderror">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn-primary w-full">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
