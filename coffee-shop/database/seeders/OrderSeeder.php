<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $products = Product::all();
        
        $statuses = ['processing', 'ready', 'completed', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'failed'];
        $paymentMethods = ['BCA', 'Mandiri', 'BNI', 'GoPay', 'OVO', 'Dana', 'ShopeePay'];
        $orderTypes = ['takeaway', 'dinein'];

        for ($i = 1; $i <= 20; $i++) {
            $user = $users->random();
            $orderType = $orderTypes[array_rand($orderTypes)];
            $orderStatus = $statuses[array_rand($statuses)];
            $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];
            
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => Order::generateOrderNumber(),
                'order_type' => $orderType,
                'total_price' => 0,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'payment_status' => $paymentStatus,
                'order_status' => $orderStatus,
                'customer_name' => $user->name,
                'customer_phone' => $user->phone,
                'customer_address' => $orderType === 'takeaway' ? $user->address : null,
                'table_number' => $orderType === 'dinein' ? rand(1, 20) : null,
                'notes' => rand(0, 1) ? 'Please make it less sweet' : null,
            ]);

            // Add 1-4 items to order
            $itemCount = rand(1, 4);
            $totalPrice = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $price = $product->price;
                $subtotal = $price * $quantity;
                $totalPrice += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_price' => $totalPrice]);
        }
    }
}
