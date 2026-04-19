@extends('layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between bg-white shadow rounded-lg p-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                <p class="text-sm text-gray-500 mt-1">Placed on {{ $order->created_at->format('M d, Y \\a\\t g:i A') }}</p>
            </div>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 mt-2 sm:mt-0">
                {{ $order->status_label }}
            </span>
        </div>

        @if(auth()->user()->isAdmin() && $order->status !== 'delivered')
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-lg font-medium mb-4">Update Status</h2>
                <form method="POST" action="{{ route('orders.update-status', $order) }}" class="flex space-x-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Update</button>
                </form>
            </div>
        @endif

        <!-- Order Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Customer & Shipping -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium mb-4">Shipping Information</h2>
                <div class="space-y-2 text-sm">
                    <div><span class="font-medium">Customer:</span> {{ $order->user->name }}</div>
                    <div><span class="font-medium">Email:</span> {{ $order->user->email }}</div>
                    <div class="font-medium mt-4">Address:</div>
                    <div>{{ $order->full_address }}</div>
                    <div>Phone: {{ $order->shipping_phone }}</div>
                    @if($order->notes)
                        <div class="mt-4 pt-4 border-t">
                            <span class="font-medium">Notes:</span> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium mb-4">Order Items</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex justify-between py-2 border-b border-gray-200 last:border-b-0">
                            <div class="flex items-center">
                                @if($item->plant->image_url)
                                    <img src="{{ $item->plant->image_url }}" alt="{{ $item->plant->name }}" class="w-16 h-16 object-cover rounded mr-4">
                                @endif
                                <div>
                                    <div class="font-medium">{{ $item->plant->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->quantity }} x ${{ number_format($item->unit_price, 2) }}</div>
                                </div>
                            </div>
                            <div class="font-semibold">${{ number_format($item->subtotal, 2) }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between text-lg font-bold">
                    <span>Total:</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
