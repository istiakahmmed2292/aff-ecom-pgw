@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800 text-white">
    <div class="container mx-auto px-4 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl font-bold mb-6 leading-tight">
                    Welcome to <span class="text-yellow-300">AffeComm</span>
                </h1>
                <p class="text-xl text-primary-100 mb-8">
                    Your one-stop shop for quality products at amazing prices. Shop now and earn rewards through our affiliate program!
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('products.index') }}" 
                       class="bg-white text-primary-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-shopping-bag mr-2"></i>Shop Now
                    </a>
                    <a href="{{ route('affiliate.dashboard') }}" 
                       class="bg-primary-500 text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-primary-400 transition shadow-lg border-2 border-white">
                        <i class="fas fa-users mr-2"></i>Join Affiliate
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="relative">
                    <div class="absolute inset-0 bg-yellow-300 rounded-full opacity-20 blur-3xl"></div>
                    <i class="fas fa-shopping-cart relative text-[300px] opacity-20"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container mx-auto px-4 py-16">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-truck text-3xl text-blue-600"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Free Shipping</h3>
            <p class="text-gray-600 text-sm">On orders over ৳500</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-3xl text-green-600"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Secure Payment</h3>
            <p class="text-gray-600 text-sm">100% secure bKash payment</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-undo text-3xl text-purple-600"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Easy Returns</h3>
            <p class="text-gray-600 text-sm">7 days return policy</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-percentage text-3xl text-orange-600"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Affiliate Program</h3>
            <p class="text-gray-600 text-sm">Earn 5% commission</p>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Featured Products</h2>
                <p class="text-gray-600">Check out our best-selling products</p>
            </div>
            <a href="{{ route('products.index') }}" 
               class="text-primary-600 hover:text-primary-700 font-semibold">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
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
                            @else
                            <span class="text-2xl font-bold text-gray-800">৳{{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>
                        
                        @if($product->stock > 0)
                        <button onclick="addToCart({{ $product->id }})"
                                class="bg-primary-600 text-white p-3 rounded-full hover:bg-primary-700 transition shadow-lg">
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
    </div>
</div>

<!-- Categories Section -->
<div class="container mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Shop by Category</h2>
        <p class="text-gray-600">Browse our wide range of categories</p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($categories as $category)
        <a href="{{ route('products.index', ['categories' => [$category->id]]) }}" 
           class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition transform hover:-translate-y-1 group">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-primary-200 transition">
                <i class="fas fa-tag text-2xl text-primary-600"></i>
            </div>
            <h3 class="font-bold text-gray-800 group-hover:text-primary-600 transition">{{ $category->name }}</h3>
            <p class="text-sm text-gray-600 mt-1">{{ $category->products_count }} products</p>
        </a>
        @endforeach
    </div>
</div>

<!-- Affiliate CTA -->
<div class="bg-gradient-to-r from-green-600 to-green-700 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <i class="fas fa-users text-6xl mb-6 opacity-90"></i>
        <h2 class="text-4xl font-bold mb-4">Join Our Affiliate Program</h2>
        <p class="text-xl text-green-100 mb-8 max-w-2xl mx-auto">
            Earn 5% commission on every sale you refer. Share your unique referral link and start earning today!
        </p>
        <div class="flex justify-center gap-4">
            @auth
            <a href="{{ route('affiliate.dashboard') }}" 
               class="bg-white text-green-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-chart-line mr-2"></i>View Dashboard
            </a>
            @else
            <a href="{{ route('register') }}" 
               class="bg-white text-green-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-user-plus mr-2"></i>Sign Up Now
            </a>
            @endauth
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="container mx-auto px-4 py-16">
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl p-12 text-white text-center">
        <i class="fas fa-envelope text-5xl mb-6 opacity-90"></i>
        <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
        <p class="text-lg text-primary-100 mb-8 max-w-xl mx-auto">
            Get the latest updates on new products, special offers, and exclusive deals!
        </p>
        <form class="max-w-md mx-auto flex gap-3">
            <input type="email" placeholder="Enter your email" required
                   class="flex-1 px-6 py-4 rounded-lg text-gray-800 focus:ring-4 focus:ring-primary-300 focus:outline-none">
            <button type="submit" 
                    class="bg-white text-primary-600 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transition shadow-lg">
                Subscribe
            </button>
        </form>
    </div>
</div>
@endsection
