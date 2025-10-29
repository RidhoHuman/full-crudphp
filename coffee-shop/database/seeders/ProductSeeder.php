<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $coffeeCategory = Category::where('slug', 'coffee')->first();
        $nonCoffeeCategory = Category::where('slug', 'non-coffee')->first();
        $foodCategory = Category::where('slug', 'food')->first();

        // Coffee products
        $coffeeProducts = [
            [
                'name' => 'Espresso',
                'description' => 'Strong and bold espresso shot made from premium arabica beans',
                'price' => 25000,
                'stock' => 100,
                'is_bestseller' => true,
                'rating_avg' => 4.8,
                'total_reviews' => 45,
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Classic cappuccino with perfect balance of espresso, steamed milk, and foam',
                'price' => 35000,
                'stock' => 80,
                'is_bestseller' => true,
                'rating_avg' => 4.7,
                'total_reviews' => 38,
            ],
            [
                'name' => 'Caffe Latte',
                'description' => 'Smooth and creamy latte with rich espresso and steamed milk',
                'price' => 38000,
                'stock' => 75,
                'is_bestseller' => false,
                'rating_avg' => 4.6,
                'total_reviews' => 32,
            ],
            [
                'name' => 'Americano',
                'description' => 'Bold espresso diluted with hot water for a smooth finish',
                'price' => 28000,
                'stock' => 90,
                'is_bestseller' => false,
                'rating_avg' => 4.5,
                'total_reviews' => 28,
            ],
            [
                'name' => 'Mocha',
                'description' => 'Delicious blend of espresso, chocolate, and steamed milk',
                'price' => 42000,
                'stock' => 60,
                'is_bestseller' => true,
                'rating_avg' => 4.9,
                'total_reviews' => 52,
            ],
        ];

        foreach ($coffeeProducts as $product) {
            Product::create(array_merge($product, [
                'category_id' => $coffeeCategory->id,
                'image' => 'https://via.placeholder.com/400x300/8B4513/FFFFFF?text=' . urlencode($product['name']),
            ]));
        }

        // Non-Coffee products
        $nonCoffeeProducts = [
            [
                'name' => 'Green Tea Latte',
                'description' => 'Smooth matcha green tea with steamed milk',
                'price' => 35000,
                'stock' => 70,
                'is_bestseller' => false,
                'rating_avg' => 4.4,
                'total_reviews' => 25,
            ],
            [
                'name' => 'Chocolate Milkshake',
                'description' => 'Rich and creamy chocolate milkshake topped with whipped cream',
                'price' => 40000,
                'stock' => 50,
                'is_bestseller' => false,
                'rating_avg' => 4.6,
                'total_reviews' => 30,
            ],
            [
                'name' => 'Strawberry Smoothie',
                'description' => 'Fresh strawberry smoothie with yogurt and honey',
                'price' => 38000,
                'stock' => 45,
                'is_bestseller' => false,
                'rating_avg' => 4.5,
                'total_reviews' => 22,
            ],
            [
                'name' => 'Lemon Tea',
                'description' => 'Refreshing iced lemon tea with fresh lemon slices',
                'price' => 25000,
                'stock' => 85,
                'is_bestseller' => false,
                'rating_avg' => 4.3,
                'total_reviews' => 18,
            ],
            [
                'name' => 'Vanilla Milkshake',
                'description' => 'Classic vanilla milkshake with premium vanilla ice cream',
                'price' => 38000,
                'stock' => 55,
                'is_bestseller' => false,
                'rating_avg' => 4.4,
                'total_reviews' => 20,
            ],
        ];

        foreach ($nonCoffeeProducts as $product) {
            Product::create(array_merge($product, [
                'category_id' => $nonCoffeeCategory->id,
                'image' => 'https://via.placeholder.com/400x300/4169E1/FFFFFF?text=' . urlencode($product['name']),
            ]));
        }

        // Food products
        $foodProducts = [
            [
                'name' => 'Croissant',
                'description' => 'Buttery and flaky French croissant baked fresh daily',
                'price' => 22000,
                'stock' => 40,
                'is_bestseller' => false,
                'rating_avg' => 4.5,
                'total_reviews' => 15,
            ],
            [
                'name' => 'Chocolate Cake',
                'description' => 'Rich chocolate cake with chocolate ganache frosting',
                'price' => 35000,
                'stock' => 30,
                'is_bestseller' => false,
                'rating_avg' => 4.7,
                'total_reviews' => 28,
            ],
            [
                'name' => 'Blueberry Muffin',
                'description' => 'Moist muffin loaded with fresh blueberries',
                'price' => 25000,
                'stock' => 35,
                'is_bestseller' => false,
                'rating_avg' => 4.4,
                'total_reviews' => 12,
            ],
            [
                'name' => 'Sandwich Club',
                'description' => 'Triple-decker sandwich with chicken, bacon, lettuce, and tomato',
                'price' => 45000,
                'stock' => 25,
                'is_bestseller' => false,
                'rating_avg' => 4.6,
                'total_reviews' => 20,
            ],
            [
                'name' => 'Cheesecake',
                'description' => 'Creamy New York style cheesecake with berry compote',
                'price' => 40000,
                'stock' => 20,
                'is_bestseller' => false,
                'rating_avg' => 4.8,
                'total_reviews' => 35,
            ],
        ];

        foreach ($foodProducts as $product) {
            Product::create(array_merge($product, [
                'category_id' => $foodCategory->id,
                'image' => 'https://via.placeholder.com/400x300/FFD700/000000?text=' . urlencode($product['name']),
            ]));
        }
    }
}
