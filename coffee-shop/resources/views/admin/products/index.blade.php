@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-coffee-800">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Add Product</a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4">Image</th>
                    <th class="text-left py-3 px-4">Name</th>
                    <th class="text-left py-3 px-4">Category</th>
                    <th class="text-left py-3 px-4">Price</th>
                    <th class="text-left py-3 px-4">Stock</th>
                    <th class="text-left py-3 px-4">Rating</th>
                    <th class="text-left py-3 px-4">Best Seller</th>
                    <th class="text-left py-3 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                    </td>
                    <td class="py-3 px-4 font-semibold">{{ $product->name }}</td>
                    <td class="py-3 px-4">{{ $product->category->name }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        <span class="badge {{ $product->stock < 10 ? 'badge-danger' : 'badge-success' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="py-3 px-4">⭐ {{ number_format($product->rating_avg, 1) }} ({{ $product->total_reviews }})</td>
                    <td class="py-3 px-4">
                        @if($product->is_bestseller)
                        <span class="badge badge-warning">Yes</span>
                        @else
                        <span class="text-gray-400">No</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
