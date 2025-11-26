@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Welcome back, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-600">Here's what's happening with your account</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-medium opacity-90">Total Orders</h3>
            <i class="fas fa-shopping-bag text-2xl opacity-75"></i>
        </div>
        <p class="text-3xl font-bold">{{ $stats['total_orders'] }}</p>
        <p class="text-xs opacity-75 mt-1">Lifetime orders</p>
    </div>
    
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-medium opacity-90">Total Spent</h3>
            <i class="fas fa-dollar-sign text-2xl opacity-75"></i>
        </div>
        <p class="text-3xl font-bold">৳{{ number_format($stats['total_spent'], 0) }}</p>
        <p class="text-xs opacity-75 mt-1">All time purchases</p>
    </div>
    
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-medium opacity-90">Pending Orders</h3>
            <i class="fas fa-clock text-2xl opacity-75"></i>
        </div>
        <p class="text-3xl font-bold">{{ $stats['pending_orders'] }}</p>
        <p class="text-xs opacity-75 mt-1">Awaiting processing</p>
    </div>
    
    <a href="{{ route('user.returns') }}" class="block bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white hover:shadow-xl transition">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-medium opacity-90">Returns</h3>
            <i class="fas fa-undo text-2xl opacity-75"></i>
        </div>
        <p class="text-3xl font-bold">{{ $stats['total_returns'] }}</p>
        <p class="text-xs opacity-75 mt-1 flex items-center">Return requests <i class="fas fa-arrow-right ml-1 text-xs"></i></p>
    </a>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-800">
            <i class="fas fa-list-alt text-primary-600 mr-2"></i>Recent Orders
        </h2>
        <a href="{{ route('user.orders') }}" class="text-primary-600 hover:text-primary-700 font-semibold text-sm">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    @if($recentOrders->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-800">#{{ $order->order_number }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $order->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-800">৳{{ number_format($order->total, 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('user.order.show', $order->id) }}" 
                               class="text-primary-600 hover:text-primary-700 font-semibold">
                            View Details
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="px-6 py-12 text-center">
        <i class="fas fa-shopping-bag text-5xl text-gray-300 mb-3"></i>
        <p class="text-gray-600 mb-4">No orders yet</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">
            Start Shopping
        </a>
    </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="grid md:grid-cols-3 gap-6">
    <a href="{{ route('products.index') }}" 
       class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center group">
        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-primary-200 transition">
            <i class="fas fa-shopping-bag text-3xl text-primary-600"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Browse Products</h3>
        <p class="text-sm text-gray-600">Discover new items</p>
    </a>
    
    <a href="{{ route('user.orders') }}" 
       class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center group">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition">
            <i class="fas fa-list-alt text-3xl text-blue-600"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Track Orders</h3>
        <p class="text-sm text-gray-600">View order status</p>
    </a>
    
    <a href="{{ route('affiliate.dashboard') }}" 
       class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center group">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-200 transition">
            <i class="fas fa-users text-3xl text-green-600"></i>
        </div>
        <h3 class="font-bold text-gray-800 mb-2">Affiliate Program</h3>
        <p class="text-sm text-gray-600">Earn commissions</p>
    </a>
</div>
@endsection
