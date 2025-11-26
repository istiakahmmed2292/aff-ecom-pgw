@extends('layouts.admin')

@section('title', 'Return Details')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2 flex items-center"><i class="fas fa-undo-alt text-primary-400 mr-3"></i> Return #R{{ str_pad($return->id,6,'0',STR_PAD_LEFT) }}</h1>
    <p class="text-gray-300">Detailed information & status management</p>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-900/30 border border-green-600/50 text-green-300 px-4 py-3 rounded">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 bg-red-900/30 border border-red-600/50 text-red-300 px-4 py-3 rounded">{{ session('error') }}</div>
@endif

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Primary Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center"><i class="fas fa-info-circle text-primary-400 mr-2"></i>Overview</h2>
            <div class="grid md:grid-cols-2 gap-4 text-gray-300 text-sm">
                <div><span class="font-semibold text-gray-200">Order:</span> #{{ $return->order->order_number }}</div>
                <div><span class="font-semibold text-gray-200">Customer:</span> {{ $return->order->user->name }} ({{ $return->order->user->email }})</div>
                <div><span class="font-semibold text-gray-200">Product:</span> {{ $return->orderItem->product->name ?? $return->orderItem->product_name }}</div>
                <div><span class="font-semibold text-gray-200">Quantity:</span> {{ $return->quantity }}</div>
                <div><span class="font-semibold text-gray-200">Refund Amount:</span> <span class="text-green-400 font-semibold">৳{{ number_format($return->refund_amount,2) }}</span></div>
                <div><span class="font-semibold text-gray-200">Status:</span> 
                    @php $statusClasses = [ 'pending'=>'bg-yellow-500/20 text-yellow-300','approved'=>'bg-blue-500/20 text-blue-300','rejected'=>'bg-red-500/20 text-red-300','completed'=>'bg-green-500/20 text-green-300']; @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$return->status] ?? 'bg-gray-600/20 text-gray-300' }}">{{ ucfirst($return->status) }}</span>
                </div>
                <div><span class="font-semibold text-gray-200">Reason:</span> {{ $return->reason }}</div>
                <div><span class="font-semibold text-gray-200">Requested:</span> {{ $return->created_at->format('M d, Y H:i') }}</div>
                <div><span class="font-semibold text-gray-200">Approved At:</span> {{ $return->approved_at ? $return->approved_at->format('M d, Y H:i') : '—' }}</div>
                <div><span class="font-semibold text-gray-200">Completed At:</span> {{ $return->completed_at ? $return->completed_at->format('M d, Y H:i') : '—' }}</div>
            </div>
            @if($return->admin_notes)
                <div class="mt-4">
                    <h3 class="text-sm font-semibold text-gray-200 mb-1">Admin Notes</h3>
                    <div class="bg-gray-700 rounded p-3 text-gray-300 text-sm">{{ $return->admin_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Status Actions -->
        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center"><i class="fas fa-exchange-alt text-primary-400 mr-2"></i>Status Management</h2>
            <div class="flex flex-wrap gap-3 mb-6">
                @if($return->status === 'pending')
                    <form method="POST" action="{{ route('admin.returns.updateStatus', $return->id) }}">@csrf @method('PUT')<input type="hidden" name="status" value="approved"><button class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white text-sm">Approve</button></form>
                    <form method="POST" action="{{ route('admin.returns.updateStatus', $return->id) }}">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><button class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm">Reject</button></form>
                @endif
                @if($return->status === 'approved')
                    <form method="POST" action="{{ route('admin.returns.updateStatus', $return->id) }}">@csrf @method('PUT')<input type="hidden" name="status" value="completed"><button class="px-4 py-2 rounded bg-green-600 hover:bg-green-700 text-white text-sm">Complete & Refund</button></form>
                @endif
            </div>

            <!-- Manual Update Form -->
            <form method="POST" action="{{ route('admin.returns.updateStatus', $return->id) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Set Status</label>
                    <select name="status" class="w-full bg-gray-700 text-gray-200 rounded px-3 py-2" required>
                        @foreach(['pending','approved','rejected','completed'] as $opt)
                            <option value="{{ $opt }}" {{ $return->status === $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Admin Notes (optional)</label>
                    <textarea name="admin_notes" rows="4" class="w-full bg-gray-700 text-gray-200 rounded px-3 py-2" placeholder="Add internal notes...">{{ old('admin_notes', $return->admin_notes) }}</textarea>
                </div>
                <button class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded font-semibold">Update Status</button>
            </form>
        </div>
    </div>

    <!-- Order Snapshot -->
    <div class="space-y-6">
        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center"><i class="fas fa-shopping-cart text-primary-400 mr-2"></i>Order Snapshot</h2>
            <div class="text-sm text-gray-300 space-y-2">
                <div class="flex justify-between"><span class="text-gray-400">Order Total:</span><span class="font-semibold text-green-400">৳{{ number_format($return->order->total,2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Payment Status:</span><span class="font-semibold text-gray-200">{{ ucfirst($return->order->payment_status) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Order Status:</span><span class="font-semibold text-gray-200">{{ ucfirst($return->order->status) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Refunded So Far:</span><span class="font-semibold text-yellow-300">৳{{ number_format(\App\Models\Payment::where('order_id',$return->order->id)->where('status','refunded')->sum('amount'),2) }}</span></div>
            </div>
            <a href="{{ route('admin.orders.show', $return->order->id) }}" class="mt-4 inline-block text-primary-400 hover:text-primary-300 text-sm font-semibold">View Full Order &rarr;</a>
        </div>
        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center"><i class="fas fa-user text-primary-400 mr-2"></i>Customer</h2>
            <div class="text-sm text-gray-300 space-y-2">
                <div class="font-semibold text-gray-200">{{ $return->order->user->name }}</div>
                <div>{{ $return->order->user->email }}</div>
                <div>{{ $return->order->user->created_at->format('M d, Y') }} (joined)</div>
            </div>
        </div>
    </div>
</div>
@endsection
