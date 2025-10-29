<nav class="bg-white shadow-md sticky top-0 z-40">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <span class="text-3xl">☕</span>
                <span class="text-2xl font-bold text-coffee-800">Coffee Shop</span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-coffee-700 font-medium">Home</a>
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-coffee-700 font-medium">Menu</a>
                <a href="{{ route('promos.index') }}" class="text-gray-700 hover:text-coffee-700 font-medium">Promo</a>
                
                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-coffee-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span id="cart-counter" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ auth()->user()->carts->sum('quantity') }}
                    </span>
                </a>
                
                <!-- Profile Dropdown -->
                <div class="relative group">
                    <button class="flex items-center space-x-2 text-gray-700 hover:text-coffee-700">
                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                             alt="Avatar" 
                             class="w-8 h-8 rounded-full">
                        <span class="font-medium">{{ auth()->user()->name }}</span>
                    </button>
                    
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block">
                        <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="{{ route('orders.my') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>
                        <hr class="my-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-700" onclick="toggleMobileMenu()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-coffee-700">Home</a>
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-coffee-700">Menu</a>
            <a href="{{ route('promos.index') }}" class="block py-2 text-gray-700 hover:text-coffee-700">Promo</a>
            <a href="{{ route('cart.index') }}" class="block py-2 text-gray-700 hover:text-coffee-700">Cart</a>
            <a href="{{ route('profile.index') }}" class="block py-2 text-gray-700 hover:text-coffee-700">Profile</a>
            <a href="{{ route('orders.my') }}" class="block py-2 text-gray-700 hover:text-coffee-700">My Orders</a>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-700">Logout</button>
            </form>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    document.getElementById('mobile-menu').classList.toggle('hidden');
}

// Update cart counter on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCounter();
});
</script>
