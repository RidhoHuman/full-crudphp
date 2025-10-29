<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel' }} - Coffee Shop</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-coffee-900 text-white">
            <div class="p-6">
                <h1 class="text-2xl font-bold">☕ Coffee Shop</h1>
                <p class="text-coffee-200 text-sm">Admin Panel</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.dashboard') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.products.*') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    📦 Products
                </a>
                <a href="{{ route('admin.categories.index') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.categories.*') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    📁 Categories
                </a>
                <a href="{{ route('admin.promos.index') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.promos.*') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    🎁 Promos
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.orders.*') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    🛒 Orders
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="block px-6 py-3 hover:bg-coffee-800 {{ request()->routeIs('admin.reviews.*') ? 'bg-coffee-800 border-l-4 border-yellow-400' : '' }}">
                    ⭐ Reviews
                </a>
            </nav>
            
            <div class="absolute bottom-0 w-64 p-6 border-t border-coffee-700">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-coffee-700 rounded-full flex items-center justify-center">
                        👤
                    </div>
                    <div>
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-coffee-200">Administrator</p>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
    
    @if(session('success'))
    <script>
        showToast('{{ session('success') }}', 'success');
    </script>
    @endif
    
    @if(session('error'))
    <script>
        showToast('{{ session('error') }}', 'error');
    </script>
    @endif
</body>
</html>
