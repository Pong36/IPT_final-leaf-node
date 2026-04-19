@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-2xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0 bg-white shadow rounded-lg">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>

        <!-- Cart Summary -->
        <div class="mb-8 p-6 bg-gray-50 rounded-lg">
            <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
            <div class="space-y-3">
                @foreach($plants as $plant)
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                        <div class="flex items-center">
                            <img src="{{ $plant->image_url ?? 'https://placehold.co/96x96?text=Plant' }}" alt="{{ $plant->name }}" class="w-12 h-12 object-cover rounded mr-4">
                            <div>
                                <div class="font-medium">{{ $plant->name }}</div>
                                <div class="text-sm text-gray-500">Qty: {{ $cart[$plant->id] }}</div>
                            </div>
                        </div>
                        <div class="font-semibold">${{ number_format($plant->price * $cart[$plant->id], 2) }}</div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between text-xl font-bold text-gray-900">
                    <span>Total: ${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Form -->
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-medium mb-4">Shipping Address</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                            <input type="text" id="shipping_address" name="shipping_address" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 @error('shipping_address') border-red-500 @enderror"
                                   value="{{ old('shipping_address') }}">
                            @error('shipping_address')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="shipping_city" class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                            <input type="text" id="shipping_city" name="shipping_city" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 @error('shipping_city') border-red-500 @enderror"
                                   value="{{ old('shipping_city') }}">
                            @error('shipping_city')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="shipping_state" class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                            <input type="text" id="shipping_state" name="shipping_state" required maxlength="2"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 @error('shipping_state') border-red-500 @enderror"
                                   value="{{ old('shipping_state') }}">
                            @error('shipping_state')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="shipping_zip" class="block text-sm font-medium text-gray-700 mb-1">ZIP Code *</label>
                            <input type="text" id="shipping_zip" name="shipping_zip" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 @error('shipping_zip') border-red-500 @enderror"
                                   value="{{ old('shipping_zip') }}">
                            @error('shipping_zip')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="shipping_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                        <input type="tel" id="shipping_phone" name="shipping_phone" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 @error('shipping_phone') border-red-500 @enderror"
                               value="{{ old('shipping_phone') }}">
                        @error('shipping_phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Order Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                  placeholder="Any special instructions?">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('cart.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Back to Cart
                </a>
                <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Place Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
