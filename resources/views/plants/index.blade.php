@extends('layouts.app')

@section('title', 'Our Plants')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Our Plant Collection</h2>
            <p class="mt-2 text-gray-600">Find your perfect green companion</p>
        </div>

        <!-- Filters -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="GET" action="{{ route('plants.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Light Level</label>
                        <select name="light_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">All</option>
                            <option value="low" {{ request('light_level') == 'low' ? 'selected' : '' }}>Low Light</option>
                            <option value="medium" {{ request('light_level') == 'medium' ? 'selected' : '' }}>Medium Light</option>
                            <option value="bright" {{ request('light_level') == 'bright' ? 'selected' : '' }}>Bright Light</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Difficulty</label>
                        <select name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">All</option>
                            <option value="beginner" {{ request('difficulty') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ request('difficulty') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="expert" {{ request('difficulty') == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" step="0.01">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" step="0.01">
                    </div>

                    <div class="md:col-span-4">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Apply Filters
                        </button>
                        <a href="{{ route('plants.index') }}" class="ml-2 text-gray-600 hover:text-gray-900">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Plants Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($plants as $plant)
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    @if($plant->image_path)
                        <img src="{{ asset('storage/' . $plant->image_path) }}"
                             alt="{{ $plant->name }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No image</span>
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $plant->name }}</h3>
                        <p class="text-sm text-gray-600 italic">{{ $plant->scientific_name }}</p>

                        <div class="mt-2">
                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">
                                {{ ucfirst($plant->difficulty_level) }}
                            </span>
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded ml-1">
                                {{ ucfirst($plant->light_level) }} Light
                            </span>
                        </div>

                        <p class="mt-3 text-2xl font-bold text-green-600">${{ number_format($plant->price, 2) }}</p>

                        @if($plant->stock_quantity > 0)
                            <p class="text-sm text-gray-600">In Stock: {{ $plant->stock_quantity }}</p>
                        @else
                            <p class="text-sm text-red-600">Out of Stock</p>
                        @endif

                        <div class="mt-4 space-y-2">
                            <a href="{{ route('plants.show', $plant) }}"
                               class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                View Details
                            </a>

                            @if($plant->stock_quantity > 0)
                                <form action="{{ route('cart.add', $plant) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                            class="w-full bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                                        Add to Cart
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
{{ $plants->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
