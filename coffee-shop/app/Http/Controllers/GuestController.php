<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function landing()
    {
        $promos = Promo::active()->take(5)->get();
        $bestSellers = Product::where('is_bestseller', true)
                              ->where('stock', '>', 0)
                              ->take(6)
                              ->get();
        
        return view('guest.landing', compact('promos', 'bestSellers'));
    }
}
