<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Order;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $completedOrders = Order::where('order_status', 'completed')->with('orderItems')->get();
        
        $comments = [
            'Excellent product! Highly recommended.',
            'Very good quality and taste.',
            'Love it! Will order again.',
            'Great service and delicious!',
            'Perfect! Exactly what I wanted.',
            'Good but could be better.',
            'Nice taste and presentation.',
            'Satisfied with my purchase.',
            'Amazing! Best coffee in town.',
            'Decent quality for the price.',
        ];

        foreach ($completedOrders as $order) {
            // Review 50-80% of items in completed orders
            $itemsToReview = $order->orderItems->random(rand(1, max(1, ceil($order->orderItems->count() * 0.8))));
            
            foreach ($itemsToReview as $item) {
                Review::create([
                    'product_id' => $item->product_id,
                    'user_id' => $order->user_id,
                    'order_id' => $order->id,
                    'rating' => rand(3, 5),
                    'comment' => $comments[array_rand($comments)],
                ]);
            }
        }
    }
}
