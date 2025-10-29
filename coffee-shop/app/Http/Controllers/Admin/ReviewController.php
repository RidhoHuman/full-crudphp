<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['product', 'user', 'order'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);
        
        return view('admin.reviews.index', compact('reviews'));
    }
    
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        
        return back()->with('success', 'Review deleted successfully!');
    }
}
