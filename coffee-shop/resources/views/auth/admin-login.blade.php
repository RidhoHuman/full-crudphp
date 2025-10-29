@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-coffee-800 to-coffee-600 py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">☕ Coffee Shop</h1>
            <p class="text-coffee-100">Admin Panel Login</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-xl p-8">
            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                
                @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
                @endif
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="input-field @error('email') border-red-500 @enderror" 
                           placeholder="admin@coffeeshop.com" required autofocus>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" name="password" 
                           class="input-field @error('password') border-red-500 @enderror" 
                           placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-primary w-full text-lg py-3">
                    Login to Admin Panel
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="{{ route('landing') }}" class="text-coffee-700 hover:underline">
                    ← Back to Home
                </a>
            </div>
        </div>
        
        <div class="mt-6 text-center text-coffee-100 text-sm">
            <p>Default credentials: admin@coffeeshop.com / admin123</p>
        </div>
    </div>
</div>
@endsection
