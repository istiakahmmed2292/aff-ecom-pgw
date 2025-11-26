@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-primary-600">Products</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index', ['categories' => [$product->category_id]]) }}" class="hover:text-primary-600">
            {{ $product->category->name }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-800 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-8 mb-12">
        <!-- Product Image -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}"
                 class="w-full h-auto rounded-lg mb-4">
            @else
            <div class="w-full h-96 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg flex items-center justify-center mb-4">
                <i class="fas fa-image text-9xl text-gray-400"></i>
            </div>
            @endif
            
            <!-- Additional Product Images (if you add them later) -->
            <div class="grid grid-cols-4 gap-2">
                @for($i = 0; $i < 4; $i++)
                <div class="border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-primary-600 transition">
                    <div class="bg-gray-100 aspect-square rounded flex items-center justify-center">
                        <i class="fas fa-image text-2xl text-gray-300"></i>
                    </div>
                </div>
                @endfor
            </div>
        </div>

        <!-- Product Details -->
        <div>
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                
                <!-- Category & Stock -->
                <div class="flex items-center gap-4 mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-700">
                        <i class="fas fa-tag mr-2"></i>{{ $product->category->name }}
                    </span>
                    
                    @if($product->stock > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                        <i class="fas fa-check-circle mr-2"></i>In Stock ({{ $product->stock }})
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                        <i class="fas fa-times-circle mr-2"></i>Out of Stock
                    </span>
                    @endif
                </div>

                <!-- Price -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    @if($product->is_on_sale)
                    <div class="flex items-baseline gap-3 mb-2">
                        <span class="text-4xl font-bold text-primary-600">৳{{ number_format($product->effective_price, 2) }}</span>
                        <span class="text-2xl text-gray-400 line-through">৳{{ number_format($product->price, 2) }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-500 text-white">
                            SALE
                        </span>
                    </div>
                    <p class="text-lg text-red-600 font-semibold">
                        You save ৳{{ number_format($product->price - $product->effective_price, 2) }}!
                    </p>
                    @else
                    <div class="text-4xl font-bold text-gray-800">৳{{ number_format($product->price, 2) }}</div>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Product Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>

                <!-- Quantity & Add to Cart -->
                @if($product->stock > 0)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="button" onclick="decreaseQty()" 
                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-16 text-center border-x border-gray-300 py-2 focus:outline-none">
                            <button type="button" onclick="increaseQty()" 
                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <span class="text-sm text-gray-600">Max: {{ $product->stock }} items</span>
                    </div>
                </div>

                <div class="flex gap-3 mb-6">
                    <button onclick="addToCartWithQty({{ $product->id }})" 
                            class="flex-1 bg-primary-600 text-white py-3 rounded-lg font-bold text-lg hover:bg-primary-700 transition shadow-lg">
                        <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                    </button>
                    <button class="bg-gray-200 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-heart text-xl"></i>
                    </button>
                </div>
                @else
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-700 font-semibold">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        This product is currently out of stock
                    </p>
                </div>
                @endif

                <!-- Features -->
                <div class="grid grid-cols-2 gap-4 pt-6 border-t border-gray-200">
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-truck text-primary-600 mr-3 text-xl"></i>
                        <div>
                            <p class="font-semibold">Free Delivery</p>
                            <p class="text-sm text-gray-500">On orders over ৳500</p>
                        </div>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-shield-alt text-primary-600 mr-3 text-xl"></i>
                        <div>
                            <p class="font-semibold">Secure Payment</p>
                            <p class="text-sm text-gray-500">100% secure bKash</p>
                        </div>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-undo text-primary-600 mr-3 text-xl"></i>
                        <div>
                            <p class="font-semibold">Easy Returns</p>
                            <p class="text-sm text-gray-500">7 days return policy</p>
                        </div>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-headset text-primary-600 mr-3 text-xl"></i>
                        <div>
                            <p class="font-semibold">24/7 Support</p>
                            <p class="text-sm text-gray-500">Dedicated support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts && $relatedProducts->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <a href="{{ route('products.show', $related->id) }}">
                    @if($related->image)
                    <img src="{{ asset('storage/' . $related->image) }}" 
                         alt="{{ $related->name }}"
                         class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    </div>
                    @endif
                </a>
                
                <div class="p-4">
                    <a href="{{ route('products.show', $related->id) }}">
                        <h3 class="font-bold text-gray-800 mb-2 hover:text-primary-600 transition line-clamp-2">
                            {{ $related->name }}
                        </h3>
                    </a>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-primary-600">৳{{ number_format($related->effective_price, 2) }}</span>
                        @if($related->stock > 0)
                        <button onclick="addToCart({{ $related->id }})"
                                class="bg-primary-600 text-white p-2 rounded-full hover:bg-primary-700 transition">
                            <i class="fas fa-shopping-cart text-sm"></i>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    const current = parseInt(input.value);
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}

function addToCartWithQty(productId) {
    const quantity = document.getElementById('quantity').value;
    addToCart(productId, quantity);
}
</script>
@endsection
