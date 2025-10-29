<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.promos.index', compact('promos'));
    }
    
    public function create()
    {
        return view('admin.promos.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'discount_percentage' => 'required|integer|min:0|max:100',
            'valid_until' => 'required|date|after:today',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        Promo::create($validated);
        
        return redirect()->route('admin.promos.index')
                       ->with('success', 'Promo created successfully!');
    }
    
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin.promos.edit', compact('promo'));
    }
    
    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'discount_percentage' => 'required|integer|min:0|max:100',
            'valid_until' => 'required|date',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            if ($promo->image) {
                Storage::disk('public')->delete($promo->image);
            }
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        $promo->update($validated);
        
        return redirect()->route('admin.promos.index')
                       ->with('success', 'Promo updated successfully!');
    }
    
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        
        if ($promo->image) {
            Storage::disk('public')->delete($promo->image);
        }
        
        $promo->delete();
        
        return redirect()->route('admin.promos.index')
                       ->with('success', 'Promo deleted successfully!');
    }
}
