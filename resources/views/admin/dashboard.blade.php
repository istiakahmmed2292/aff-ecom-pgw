@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Dashboard Overview</h1>
    <p class="text-gray-300">Welcome to your admin panel</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm opacity-90">Total Revenue</p>
                <h3 class="text-3xl font-bold">৳{{ number_format($stats['total_revenue'], 0) }}</h3>
                <p class="text-xs opacity-75 mt-1">+12% from last month</p>
            </div>
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm opacity-90">Total Orders</p>
                <h3 class="text-3xl font-bold">{{ $stats['total_orders'] }}</h3>
                <p class="text-xs opacity-75 mt-1">{{ $stats['pending_orders'] }} pending</p>
            </div>
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm opacity-90">Total Products</p>
                <h3 class="text-3xl font-bold">{{ $stats['total_products'] }}</h3>
                <p class="text-xs opacity-75 mt-1">{{ $stats['low_stock_products'] }} low stock</p>
            </div>
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm opacity-90">Net Profit</p>
                <h3 class="text-3xl font-bold">৳{{ number_format($stats['total_profit'], 0) }}</h3>
                <p class="text-xs opacity-75 mt-1">After commissions</p>
            </div>
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Orders -->
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Sales Chart -->
    <div class="bg-gray-800 rounded-lg shadow-xl p-6">
        <h2 class="text-xl font-bold text-white mb-6">Sales Overview</h2>
        <canvas id="salesChart" height="250"></canvas>
    </div>
    
    <!-- Order Status Distribution -->
    <div class="bg-gray-800 rounded-lg shadow-xl p-6">
        <h2 class="text-xl font-bold text-white mb-6">Order Status</h2>
        <canvas id="orderStatusChart" height="250"></canvas>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-700">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-clock text-yellow-400 mr-2"></i>Recent Orders
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-primary-400 hover:text-primary-300 font-semibold">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-gray-700">
                    <td class="px-6 py-4">
                        <span class="font-semibold text-white">#{{ $order->order_number }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $order->user->name }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-green-400">৳{{ number_format($order->total, 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-500/20 text-yellow-400',
                                'processing' => 'bg-blue-500/20 text-blue-400',
                                'shipped' => 'bg-purple-500/20 text-purple-400',
                                'delivered' => 'bg-green-500/20 text-green-400',
                                'cancelled' => 'bg-red-500/20 text-red-400'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-500/20 text-gray-400' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $order->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                           class="text-primary-400 hover:text-primary-300 font-semibold">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Low Stock Products Alert -->
@if($lowStockProducts->count() > 0)
<div class="bg-red-900/20 border border-red-500/50 rounded-lg p-6">
    <div class="flex items-center mb-4">
        <i class="fas fa-exclamation-triangle text-red-400 text-2xl mr-3"></i>
        <h2 class="text-xl font-bold text-white">Low Stock Alert</h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($lowStockProducts as $product)
        <div class="bg-gray-800 rounded-lg p-4 flex items-center justify-between">
            <div>
                <p class="font-semibold text-white">{{ $product->name }}</p>
                <p class="text-sm text-gray-400">Stock: <span class="text-red-400 font-bold">{{ $product->stock }}</span> units</p>
            </div>
            <a href="{{ route('admin.products.edit', $product->id) }}" 
               class="bg-primary-600 text-white px-3 py-1 rounded text-sm hover:bg-primary-700 transition">
                Restock
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

<script>
// Sales Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData['labels']) !!},
        datasets: [{
            label: 'Sales',
            data: {!! json_encode($chartData['sales']) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#fff' } }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { color: '#9ca3af' },
                grid: { color: 'rgba(156, 163, 175, 0.1)' }
            },
            x: {
                ticks: { color: '#9ca3af' },
                grid: { color: 'rgba(156, 163, 175, 0.1)' }
            }
        }
    }
});

// Order Status Chart
const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
new Chart(orderStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
        datasets: [{
            data: {!! json_encode($orderStatusData) !!},
            backgroundColor: [
                'rgb(234, 179, 8)',
                'rgb(59, 130, 246)',
                'rgb(168, 85, 247)',
                'rgb(34, 197, 94)',
                'rgb(239, 68, 68)'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#fff', padding: 15 }
            }
        }
    }
});
</script>
@endsection
