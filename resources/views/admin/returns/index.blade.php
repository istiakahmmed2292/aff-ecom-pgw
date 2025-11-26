@extends('layouts.admin')

@section('title', 'Returns')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2 flex items-center"><i class="fas fa-undo-alt text-primary-400 mr-3"></i> Product Returns</h1>
    <p class="text-gray-300">Review and manage return requests</p>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-900/30 border border-green-600/50 text-green-300 px-4 py-3 rounded">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 bg-red-900/30 border border-red-600/50 text-red-300 px-4 py-3 rounded">{{ session('error') }}</div>
@endif

<div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-700 flex items-center justify-between">
        <form method="GET" class="flex items-center gap-3">
            <label class="text-gray-300 text-sm">Filter:</label>
            <select name="status" class="bg-gray-700 text-gray-200 rounded px-3 py-2">
                <option value="">All</option>
                @foreach(['pending','approved','rejected','completed'] as $opt)
                    <option value="{{ $opt }}" {{ ($status ?? '') === $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                @endforeach
            </select>
            <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded">Apply</button>
        </form>
        <div class="text-gray-300 text-sm">Total: {{ $returns->total() }}</div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Qty</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Refund</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Requested</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @php
                    $statusClasses = [
                        'pending' => 'bg-yellow-500/20 text-yellow-300',
                        'approved' => 'bg-blue-500/20 text-blue-300',
                        'rejected' => 'bg-red-500/20 text-red-300',
                        'completed' => 'bg-green-500/20 text-green-300',
                    ];
                @endphp
                @foreach($returns as $ret)
                <tr class="hover:bg-gray-700">
                    <td class="px-6 py-4 text-gray-200">#R{{ str_pad($ret->id,6,'0',STR_PAD_LEFT) }}</td>
                    <td class="px-6 py-4 text-primary-400 font-semibold">#{{ $ret->order->order_number }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $ret->order->user->name }}</td>
                    <td class="px-6 py-4 text-gray-200">{{ $ret->orderItem->product->name ?? $ret->orderItem->product_name }}</td>
                    <td class="px-6 py-4 text-gray-200">{{ $ret->quantity }}</td>
                    <td class="px-6 py-4 text-green-400 font-semibold">৳{{ number_format($ret->refund_amount,2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$ret->status] ?? 'bg-gray-600/20 text-gray-300' }}">{{ ucfirst($ret->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">{{ $ret->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.returns.show', $ret->id) }}" class="text-primary-400 hover:text-primary-300 font-semibold">Manage</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-700">
        {{ $returns->withQueryString()->links() }}
    </div>
</div>
@endsection
