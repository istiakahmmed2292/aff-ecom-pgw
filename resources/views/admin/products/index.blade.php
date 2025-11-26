@extends('layouts.admin')

@section('title', 'Products Management')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Products Management</h1>
        <p class="text-gray-300">Manage your product inventory</p>
    </div>
    <a href="{{ route('admin.products.create') }}" 
       class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">
        <i class="fas fa-plus mr-2"></i>Add New Product
    </a>
</div>

<!-- Search and Filter -->
<div class="bg-gray-800 rounded-lg shadow-xl p-6 mb-6">
    <form method="GET" class="grid md:grid-cols-4 gap-4">
        <input type="text" name="search" placeholder="Search products..." 
               value="{{ request('search') }}"
               class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
        
        <select name="category" class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-primary-500">
            <option value="">All Categories</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
            @endforeach
        </select>
        
        <select name="stock" class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-primary-500">
            <option value="">All Stock</option>
            <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
            <option value="low_stock" {{ request('stock') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
            <option value="out_of_stock" {{ request('stock') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        
        <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">
            <i class="fas fa-search mr-2"></i>Filter
        </button>
    </form>
</div>

<!-- Products Table -->
<div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Cost</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse($products as $product)
                <tr class="hover:bg-gray-700">
                    <td class="px-6 py-4">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-16 bg-gray-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-white">{{ $product->name }}</p>
                        <p class="text-sm text-gray-400">{{ Str::limit($product->description, 40) }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $product->category->name }}
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-green-400">৳{{ number_format($product->price, 2) }}</p>
                        @if($product->sale_price)
                        <p class="text-sm text-yellow-400">Sale: ৳{{ number_format($product->sale_price, 2) }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        ৳{{ number_format($product->cost_price, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        @if($product->stock > 10)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400">
                            {{ $product->stock }} units
                        </span>
                        @elseif($product->stock > 0)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400">
                            {{ $product->stock }} units
                        </span>
                        @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400">
                            Out of Stock
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($product->is_active)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400">
                            Active
                        </span>
                        @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-500/20 text-gray-400">
                            Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                               class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <i class="fas fa-box-open text-5xl text-gray-600 mb-3"></i>
                        <p class="text-gray-400">No products found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection
