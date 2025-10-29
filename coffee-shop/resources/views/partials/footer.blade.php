<footer class="bg-coffee-900 text-white mt-16">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- About -->
            <div>
                <h3 class="text-xl font-bold mb-4">Coffee Shop</h3>
                <p class="text-coffee-200">
                    Your favorite place for premium coffee and delicious treats. 
                    We serve the best coffee in town with love and passion.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-coffee-200 hover:text-white">Menu</a></li>
                    <li><a href="{{ route('promos.index') }}" class="text-coffee-200 hover:text-white">Promotions</a></li>
                    <li><a href="{{ route('orders.my') }}" class="text-coffee-200 hover:text-white">My Orders</a></li>
                    <li><a href="{{ route('profile.index') }}" class="text-coffee-200 hover:text-white">Profile</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h3 class="text-xl font-bold mb-4">Contact Us</h3>
                <ul class="space-y-2 text-coffee-200">
                    <li>📍 Jl. Coffee Street No. 123</li>
                    <li>📞 +62 812-3456-7890</li>
                    <li>✉️ info@coffeeshop.com</li>
                    <li>🕐 Mon-Sun: 08:00 - 22:00</li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-coffee-700 mt-8 pt-8 text-center text-coffee-200">
            <p>&copy; {{ date('Y') }} Coffee Shop. All rights reserved.</p>
        </div>
    </div>
</footer>
