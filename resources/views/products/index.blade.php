@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Our Products</h1>
        <p class="text-lg text-primary-100">Discover amazing deals on quality products</p>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap gap-6">
        <!-- Sidebar Filters -->
        <div class="w-full lg:w-64">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-filter mr-2 text-primary-600"></i>Filters
                </h3>
                
                <form method="GET" action="{{ route('products.index') }}" class="space-y-6">
                    <!-- Category Filter -->
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">Categories</h4>
                        <div class="space-y-2">
                            @foreach($categories as $category)
                            <label class="flex items-center hover:bg-gray-50 p-2 rounded cursor-pointer">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                       {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}
                                       class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
                                       onchange="this.form.submit()">
                                <span class="ml-2 text-sm text-gray-700">{{ $category->name }}</span>
                                <span class="ml-auto text-xs text-gray-500">({{ $category->products_count }})</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">Price Range</h4>
                        <div class="space-y-2">
                            <input type="number" name="min_price" placeholder="Min" 
                                   value="{{ request('min_price') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <input type="number" name="max_price" placeholder="Max" 
                                   value="{{ request('max_price') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Stock Filter -->
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">Availability</h4>
                        <label class="flex items-center hover:bg-gray-50 p-2 rounded cursor-pointer">
                            <input type="checkbox" name="in_stock" value="1"
                                   {{ request('in_stock') ? 'checked' : '' }}
                                   class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
                                   onchange="this.form.submit()">
                            <span class="ml-2 text-sm text-gray-700">In Stock Only</span>
                        </label>
                    </div>

                    <!-- Sale Items -->
                    <div>
                        <label class="flex items-center hover:bg-gray-50 p-2 rounded cursor-pointer">
                            <input type="checkbox" name="on_sale" value="1"
                                   {{ request('on_sale') ? 'checked' : '' }}
                                   class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
                                   onchange="this.form.submit()">
                            <span class="ml-2 text-sm text-gray-700">On Sale</span>
                        </label>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-primary-600 text-white py-2 rounded font-semibold hover:bg-primary-700 transition">
                            Apply
                        </button>
                        <a href="{{ route('products.index') }}" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded font-semibold hover:bg-gray-300 transition text-center">
                            Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Sort and View Options -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex items-center justify-between">
                <p class="text-gray-600">
                    <span class="font-semibold text-gray-800">{{ $products->total() }}</span> products found
                </p>
                
                <div class="flex items-center gap-4">
                    <label class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">Sort by:</span>
                        <select name="sort" onchange="window.location.href='{{ route('products.index') }}?sort=' + this.value"
                                class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                        </select>
                    </label>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1 group">
                    <div class="relative">
                        <a href="{{ route('products.show', $product->id) }}">
                            @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-64 object-cover group-hover:scale-105 transition duration-300">
                            @else
                            <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                <i class="fas fa-image text-6xl text-gray-400"></i>
                            </div>
                            @endif
                        </a>
                        
                        @if($product->is_on_sale)
                        <div class="absolute top-2 left-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            SALE
                        </div>
                        @endif
                        
                        @if($product->stock <= 0)
                        <div class="absolute top-2 right-2 bg-gray-900 text-white px-3 py-1 rounded-full text-sm font-bold">
                            Out of Stock
                        </div>
                        @elseif($product->stock < 10)
                        <div class="absolute top-2 right-2 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            Low Stock
                        </div>
                        @endif
                    </div>
                    
                    <div class="p-4">
                        <a href="{{ route('products.show', $product->id) }}">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-primary-600 transition line-clamp-2">
                                {{ $product->name }}
                            </h3>
                        </a>
                        
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                            {{ $product->description }}
                        </p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                @if($product->is_on_sale)
                                <div class="flex items-center gap-2">
                                    <span class="text-2xl font-bold text-primary-600">৳{{ number_format($product->effective_price, 2) }}</span>
                                    <span class="text-sm text-gray-400 line-through">৳{{ number_format($product->price, 2) }}</span>
                                </div>
                                <p class="text-xs text-red-600 font-semibold">
                                    Save ৳{{ number_format($product->price - $product->effective_price, 2) }}
                                </p>
                                @else
                                <span class="text-2xl font-bold text-gray-800">৳{{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            
                            @if($product->stock > 0)
                            <button onclick="addToCart({{ $product->id }})"
                                    class="bg-primary-600 text-white p-3 rounded-full hover:bg-primary-700 transition shadow-lg">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            @else
                            <button disabled
                                    class="bg-gray-300 text-gray-500 p-3 rounded-full cursor-not-allowed">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            @endif
                        </div>
                        
                        <a href="{{ route('products.show', $product->id) }}" 
                           class="block w-full text-center py-2 border-2 border-primary-600 text-primary-600 rounded-lg font-semibold hover:bg-primary-600 hover:text-white transition">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $products->links() }}
            </div>
            @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No Products Found</h3>
                <p class="text-gray-600 mb-6">Try adjusting your filters or search terms</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                    Clear All Filters
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
