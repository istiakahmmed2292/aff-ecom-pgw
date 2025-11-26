@extends('layouts.user')

@section('title', 'My Returns')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center">
        <i class="fas fa-undo-alt text-primary-600 mr-3"></i>My Returns
    </h1>
    <p class="text-gray-600">View, track and request product returns</p>
    @if(session('success'))
        <div class="mt-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mt-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

@php
    // Build eligible items (completed orders, not already returned)
    $eligibleItems = \App\Models\OrderItem::with(['order','product'])
        ->whereHas('order', function($q){ $q->where('user_id', auth()->id())->where('status','completed'); })
        ->whereDoesntHave('returnRequest')
        ->get();
@endphp

<!-- Return Request Form -->
<div class="bg-white rounded-lg shadow-md mb-8">
    <button type="button" onclick="document.getElementById('returnRequestBox').classList.toggle('hidden')"
            class="w-full flex items-center justify-between px-6 py-4 border-b border-gray-200 hover:bg-gray-50 transition">
        <span class="font-bold text-gray-800 flex items-center">
            <i class="fas fa-plus-circle text-primary-600 mr-2"></i>Create New Return Request
        </span>
        <i class="fas fa-chevron-down text-gray-500"></i>
    </button>
    <div id="returnRequestBox" class="p-6 hidden">
        @if($eligibleItems->count() > 0)
            <form x-data="{submitting:false}" x-on:submit="submitting=true" action="{{ route('user.returns.create') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Item *</label>
                    <select name="order_item_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">-- Choose an item --</option>
                        @foreach($eligibleItems as $item)
                            <option value="{{ $item->id }}">#{{ $item->order->order_number }} • {{ $item->product->name ?? $item->product_name }} (Qty: {{ $item->quantity }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                        <input type="number" name="quantity" min="1" value="1" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
                        <select name="reason" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">-- Select reason --</option>
                            <option value="Damaged product">Damaged product</option>
                            <option value="Not as described">Not as described</option>
                            <option value="Wrong item received">Wrong item received</option>
                            <option value="Quality issue">Quality issue</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes (Optional)</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Describe the issue if needed"></textarea>
                </div>
                <button type="submit" :disabled="submitting" class="w-full bg-primary-600 text-white py-3 rounded-lg font-semibold hover:bg-primary-700 transition disabled:opacity-60 disabled:cursor-not-allowed">
                    <i class="fas fa-paper-plane mr-2"></i>Submit Return Request
                </button>
            </form>
        @else
            <div class="text-center py-6">
                <p class="text-gray-600">No eligible items for return right now.</p>
            </div>
        @endif
    </div>
</div>

@if($returns->count() > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Return ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Refund</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-blue-100 text-blue-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            'completed' => 'bg-green-100 text-green-800',
                        ];
                    @endphp
                    @foreach($returns as $return)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">#R{{ str_pad($return->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-600 font-semibold">#{{ $return->order->order_number }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $return->orderItem->product->name ?? $return->orderItem->product_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $return->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">৳{{ number_format($return->refund_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$return->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($return->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $return->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $returns->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-undo-alt text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">No Return Requests</h3>
        <p class="text-gray-600 mb-6">You haven't requested any returns yet.</p>
        <a href="{{ route('user.orders') }}" 
           class="inline-block bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
            <i class="fas fa-shopping-bag mr-2"></i>View Your Orders
        </a>
    </div>
@endif
@endsection
