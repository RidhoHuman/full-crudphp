<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $activePromos = Promo::active()->orderBy('created_at', 'desc')->get();
        $expiredPromos = Promo::where('is_active', false)
                             ->orWhere('valid_until', '<', now())
                             ->orderBy('created_at', 'desc')
                             ->get();
        
        return view('user.promos', compact('activePromos', 'expiredPromos'));
    }
}
