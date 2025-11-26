@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-shopping-cart text-primary-600 mr-3"></i>Shopping Cart
        </h1>
        <a href="{{ route('products.index') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
            <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
        </a>
    </div>

    <div id="cart-container" class="grid lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                @if($cartItems->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                    <div class="p-6 flex gap-4" id="cart-item-{{ $item->id }}">
                        <div class="w-24 h-24 flex-shrink-0">
                            @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                 alt="{{ $item->product->name }}"
                                 class="w-full h-full object-cover rounded-lg">
                            @else
                            <div class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-2xl text-gray-400"></i>
                            </div>
                            @endif
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <a href="{{ route('products.show', $item->product->id) }}" 
                                       class="text-lg font-bold text-gray-800 hover:text-primary-600 transition">
                                        {{ $item->product->name }}
                                    </a>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Category: {{ $item->product->category->name }}
                                    </p>
                                </div>
                                <button onclick="removeFromCart({{ $item->id }})" 
                                        class="text-red-500 hover:text-red-700 transition">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                </button>
                            </div>
                            
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                            class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition"
                                            {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="px-4 py-2 border-x border-gray-300 font-semibold">{{ $item->quantity }}</span>
                                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" 
                                            class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition"
                                            {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">৳{{ number_format($item->product->effective_price, 2) }} each</p>
                                    <p class="text-xl font-bold text-primary-600">
                                        ৳{{ number_format($item->subtotal, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="p-12 text-center">
                    <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Your cart is empty</h3>
                    <p class="text-gray-600 mb-6">Add some products to get started!</p>
                    <a href="{{ route('products.index') }}" 
                       class="inline-block bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                        <i class="fas fa-shopping-bag mr-2"></i>Shop Now
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Cart Summary -->
        @if($cartItems->count() > 0)
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Order Summary</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                        <span id="subtotal" class="font-semibold">৳{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Shipping</span>
                        <span class="font-semibold">
                            @if($subtotal >= 500)
                            <span class="text-green-600">Free</span>
                            @else
                            ৳50.00
                            @endif
                        </span>
                    </div>
                    <div class="border-t pt-3 flex justify-between text-lg font-bold text-gray-800">
                        <span>Total</span>
                        <span id="total" class="text-primary-600">
                            ৳{{ number_format($subtotal >= 500 ? $subtotal : $subtotal + 50, 2) }}
                        </span>
                    </div>
                </div>

                @if($subtotal < 500)
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-amber-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        Add <strong>৳{{ number_format(500 - $subtotal, 2) }}</strong> more to get free shipping!
                    </p>
                </div>
                @endif

                <a href="{{ route('checkout.index') }}" 
                   class="block w-full bg-primary-600 text-white text-center py-3 rounded-lg font-bold hover:bg-primary-700 transition shadow-lg">
                    <i class="fas fa-lock mr-2"></i>Proceed to Checkout
                </a>
                
                <div class="mt-6 space-y-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                        <span>Secure checkout</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-truck text-green-500 mr-3"></i>
                        <span>Fast delivery</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-undo text-green-500 mr-3"></i>
                        <span>Easy returns</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function updateQuantity(itemId, quantity) {
    if (quantity < 1) return;
    
    fetch(`/cart/${itemId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showNotification(data.message || 'Failed to update quantity', 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred', 'error');
    });
}

function removeFromCart(itemId) {
    if (!confirm('Remove this item from cart?')) return;
    
    fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`cart-item-${itemId}`).remove();
            showNotification('Item removed from cart', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification(data.message || 'Failed to remove item', 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred', 'error');
    });
}
</script>
@endsection
