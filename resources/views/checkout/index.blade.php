@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-credit-card text-primary-600 mr-3"></i>Checkout
        </h1>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="md:col-span-2">
                <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Shipping Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-shipping-fast text-primary-600 mr-2"></i>Shipping Information
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input type="text" name="name" value="{{ auth()->user()->name ?? old('name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                <input type="tel" name="phone" value="{{ auth()->user()->phone ?? old('phone') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                       placeholder="01XXXXXXXXX">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Shipping Address *</label>
                            <textarea name="address" rows="3" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                      placeholder="House/Flat, Street, Area">{{ auth()->user()->address ?? old('address') }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid md:grid-cols-3 gap-4 mt-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                                <input type="text" name="city" value="{{ old('city', 'Dhaka') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                       placeholder="e.g., Dhaka">
                                @error('city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Zip Code *</label>
                                <input type="text" name="zip" value="{{ old('zip', '1000') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                       placeholder="e.g., 1000">
                                @error('zip')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">State/Division (Optional)</label>
                            <input type="text" name="state" value="{{ old('state') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                   placeholder="e.g., Dhaka Division">
                            @error('state')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Order Notes (Optional)</label>
                            <textarea name="notes" rows="2"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                      placeholder="Any special instructions for delivery">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-wallet text-primary-600 mr-2"></i>Payment Method
                        </h2>
                        
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border-2 border-primary-600 rounded-lg cursor-pointer bg-primary-50">
                                <input type="radio" name="payment_method" value="bkash" checked
                                       class="w-4 h-4 text-primary-600 focus:ring-primary-500">
                                <div class="ml-3 flex items-center flex-1">
                                    <i class="fas fa-mobile-alt text-2xl text-pink-600 mr-3"></i>
                                    <div>
                                        <span class="font-semibold text-gray-800">bKash Payment</span>
                                        <p class="text-sm text-gray-600">Pay securely with bKash</p>
                                    </div>
                                </div>
                                <img src="https://seeklogo.com/images/B/bkash-logo-FBB258B90F-seeklogo.com.png" 
                                     alt="bKash" class="h-8">
                            </label>
                            
                            <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer opacity-50">
                                <input type="radio" name="payment_method" value="cod" disabled
                                       class="w-4 h-4 text-primary-600 focus:ring-primary-500">
                                <div class="ml-3 flex items-center">
                                    <i class="fas fa-money-bill-wave text-2xl text-green-600 mr-3"></i>
                                    <div>
                                        <span class="font-semibold text-gray-800">Cash on Delivery</span>
                                        <p class="text-sm text-gray-600">Coming soon</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-primary-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-primary-700 transition shadow-lg">
                        <i class="fas fa-lock mr-2"></i>Place Order Securely
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>
                    
                    <div class="space-y-3 mb-6">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-700">{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span class="font-semibold text-gray-800">৳{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="border-t pt-3 space-y-2">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal</span>
                            <span class="font-semibold">৳{{ number_format($subtotal, 2) }}</span>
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
                        <div class="border-t pt-3 flex justify-between text-xl font-bold">
                            <span>Total</span>
                            <span class="text-primary-600">৳{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-green-600 mt-1 mr-3"></i>
                            <div class="text-sm text-green-800">
                                <p class="font-semibold mb-1">Secure Checkout</p>
                                <p>Your payment information is encrypted and secure</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
