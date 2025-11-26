@extends('layouts.user')

@section('title', 'My Orders')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">My Orders</h1>
    <p class="text-gray-600">Track and manage your orders</p>
</div>

<!-- Order Filter Tabs -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('user.orders') }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ !request('status') ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            All Orders
        </a>
        <a href="{{ route('user.orders', ['status' => 'pending']) }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ request('status') == 'pending' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            Pending
        </a>
        <a href="{{ route('user.orders', ['status' => 'processing']) }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ request('status') == 'processing' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            Processing
        </a>
        <a href="{{ route('user.orders', ['status' => 'shipped']) }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ request('status') == 'shipped' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            Shipped
        </a>
        <a href="{{ route('user.orders', ['status' => 'delivered']) }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ request('status') == 'delivered' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            Delivered
        </a>
        <a href="{{ route('user.orders', ['status' => 'cancelled']) }}" 
           class="px-4 py-2 rounded-lg font-semibold {{ request('status') == 'cancelled' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition">
            Cancelled
        </a>
    </div>
</div>

<!-- Orders List -->
@if($orders->count() > 0)
<div class="space-y-4">
    @foreach($orders as $order)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-gray-600">Order</p>
                <p class="font-bold text-gray-800">#{{ $order->order_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Date</p>
                <p class="font-semibold text-gray-800">{{ $order->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total</p>
                <p class="font-bold text-primary-600">৳{{ number_format($order->total, 2) }}</p>
            </div>
            <div>
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'processing' => 'bg-blue-100 text-blue-800',
                        'shipped' => 'bg-purple-100 text-purple-800',
                        'delivered' => 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-800'
                    ];
                @endphp
                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div>
                 <a href="{{ route('user.order.show', $order->id) }}" 
                   class="bg-primary-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">
                    View Details
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                @foreach($order->items->take(3) as $item)
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 flex-shrink-0">
                        @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             alt="{{ $item->product->name }}"
                             class="w-full h-full object-cover rounded-lg">
                        @else
                        <div class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-800">{{ $item->product->name }}</h4>
                        <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }} × ৳{{ number_format($item->price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">৳{{ number_format($item->subtotal, 2) }}</p>
                    </div>
                </div>
                @endforeach
                
                @if($order->items->count() > 3)
                <p class="text-sm text-gray-600 text-center pt-2">
                    + {{ $order->items->count() - 3 }} more items
                </p>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $orders->links() }}
</div>
@else
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Orders Found</h3>
    <p class="text-gray-600 mb-6">
        @if(request('status'))
            You have no {{ request('status') }} orders
        @else
            You haven't placed any orders yet
        @endif
    </p>
    <a href="{{ route('products.index') }}" 
       class="inline-block bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
        <i class="fas fa-shopping-bag mr-2"></i>Start Shopping
    </a>
</div>
@endif
@endsection
