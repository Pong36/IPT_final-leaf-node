@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Shopping Cart</h1>

        @if(count($cartItems))
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <form id="cart-update-form" method="POST" action="{{ route('cart.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                            <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    @if($item['plant']->image_url)
                                        <img src="{{ $item['plant']->image_url }}" alt="{{ $item['plant']->name }}" class="w-20 h-20 rounded-lg object-cover">
                                    @endif

                                    <div>
                                        <div class="text-lg font-semibold text-gray-900">{{ $item['plant']->name }}</div>
                                        <div class="text-sm text-gray-500">${{ number_format($item['plant']->price, 2) }} each</div>
                                        <div class="text-sm text-gray-500">Available stock: {{ $item['plant']->stock_quantity }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <input
                                        type="number"
                                        name="quantities[{{ $item['plant']->id }}]"
                                        value="{{ $item['quantity'] }}"
                                        min="1"
                                        max="{{ $item['plant']->stock_quantity }}"
                                        class="w-24 rounded-md border-gray-300"
                                    >

                                    <div class="w-28 text-right font-semibold text-gray-900">
                                        ${{ number_format($item['subtotal'], 2) }}
                                    </div>

                                    <button
                                        type="submit"
                                        form="remove-item-{{ $item['plant']->id }}"
                                        class="text-red-600 hover:text-red-700"
                                    >
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>

                @foreach($cartItems as $item)
                    <form id="remove-item-{{ $item['plant']->id }}" method="POST" action="{{ route('cart.remove', $item['plant']->id) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach

                <div class="border-t border-gray-200 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="text-xl font-bold text-gray-900">Total: ${{ number_format($total, 2) }}</div>
                    <div class="flex gap-3">
                        <a href="{{ route('plants.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Continue Shopping
                        </a>
                        <button type="submit" form="cart-update-form" class="px-4 py-2 rounded-md bg-gray-900 text-white hover:bg-gray-800">
                            Update Cart
                        </button>
                        <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">
                            Checkout
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white shadow rounded-lg p-10 text-center">
                <h2 class="text-xl font-semibold text-gray-900">Your cart is empty.</h2>
                <p class="mt-2 text-gray-500">Add a few plants to start an order.</p>
                <a href="{{ route('plants.index') }}" class="inline-flex mt-6 px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">
                    Browse Plants
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
