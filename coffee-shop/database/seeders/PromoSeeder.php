<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promo;
use Carbon\Carbon;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'title' => 'Weekend Special - 20% Off All Coffee',
                'description' => 'Get 20% discount on all coffee beverages every weekend!',
                'image' => 'https://via.placeholder.com/800x400/8B4513/FFFFFF?text=Weekend+Special',
                'discount_percentage' => 20,
                'valid_until' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'title' => 'Buy 2 Get 1 Free - Food Items',
                'description' => 'Purchase any 2 food items and get 1 free!',
                'image' => 'https://via.placeholder.com/800x400/FFD700/000000?text=Buy+2+Get+1',
                'discount_percentage' => 33,
                'valid_until' => Carbon::now()->addDays(15),
                'is_active' => true,
            ],
            [
                'title' => 'Happy Hour - 15% Off Non-Coffee',
                'description' => 'Enjoy 15% off on all non-coffee drinks from 2-5 PM',
                'image' => 'https://via.placeholder.com/800x400/4169E1/FFFFFF?text=Happy+Hour',
                'discount_percentage' => 15,
                'valid_until' => Carbon::now()->addDays(45),
                'is_active' => true,
            ],
            [
                'title' => 'Grand Opening - 50% Off Everything',
                'description' => 'Celebrate our grand opening with 50% off all items!',
                'image' => 'https://via.placeholder.com/800x400/FF6347/FFFFFF?text=Grand+Opening',
                'discount_percentage' => 50,
                'valid_until' => Carbon::now()->subDays(10),
                'is_active' => false,
            ],
            [
                'title' => 'Student Discount - 10% Off',
                'description' => 'Students get 10% discount with valid student ID',
                'image' => 'https://via.placeholder.com/800x400/32CD32/FFFFFF?text=Student+Discount',
                'discount_percentage' => 10,
                'valid_until' => Carbon::now()->subDays(5),
                'is_active' => false,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}
