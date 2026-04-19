@extends('layouts.app')

@section('title', $plant->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Image Section -->
                    <div>
                        @if($plant->image_path)
                            <img src="{{ asset('storage/' . $plant->image_path) }}"
                                 alt="{{ $plant->name }}"
                                 class="w-full rounded-lg">
                        @endif

                        <!-- QR Code -->
                        @if($plant->qr_code_path)
                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                <h4 class="font-semibold mb-2">Scan for Plant Info</h4>
                                <img src="{{ asset('storage/' . $plant->qr_code_path) }}"
                                     alt="QR Code"
                                     class="w-32 h-32">
                            </div>
                        @endif
                    </div>

                    <!-- Details Section -->
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $plant->name }}</h1>
                        <p class="text-lg text-gray-600 italic">{{ $plant->scientific_name }}</p>

                        <div class="mt-4">
                            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                {{ ucfirst($plant->difficulty_level) }} Level
                            </span>
                            <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm ml-2">
                                {{ ucfirst($plant->light_level) }} Light
                            </span>
                            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm ml-2">
                                Water: {{ ucfirst($plant->watering_frequency) }}
                            </span>
                        </div>

                        <p class="mt-6 text-gray-700">{{ $plant->description }}</p>

                        <div class="mt-6">
                            <p class="text-4xl font-bold text-green-600">${{ number_format($plant->price, 2) }}</p>

                            @if($plant->stock_quantity > 0)
                                <p class="text-sm text-gray-600 mt-1">In Stock: {{ $plant->stock_quantity }} available</p>
                            @else
                                <p class="text-sm text-red-600 mt-1">Out of Stock</p>
                            @endif
                        </div>

                        @if($plant->stock_quantity > 0)
                            <form action="{{ route('cart.add', $plant) }}" method="POST" class="mt-6">
                                @csrf
                                <div class="flex items-center space-x-4">
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $plant->stock_quantity }}"
                                           class="w-20 rounded-md border-gray-300 shadow-sm">
                                    <button type="submit"
                                            class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700">
                                        Add to Cart
                                    </button>
                                </div>
                            </form>
                        @endif

                        <!-- Care Guide Section -->
                        @if($plant->careGuide)
                            <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                                <h3 class="text-xl font-semibold mb-4">Care Instructions</h3>

                                <div class="space-y-3">
                                    <div>
                                        <strong class="text-gray-700">💧 Watering:</strong>
                                        <p class="text-gray-600">{{ $plant->careGuide->watering_instructions }}</p>
                                    </div>

                                    <div>
                                        <strong class="text-gray-700">☀️ Light:</strong>
                                        <p class="text-gray-600">{{ $plant->careGuide->light_requirements }}</p>
                                    </div>

                                    <div>
                                        <strong class="text-gray-700">🌱 Soil:</strong>
                                        <p class="text-gray-600">{{ $plant->careGuide->soil_recommendations }}</p>
                                    </div>
                                </div>

                                @if($plant->careGuide->pdf_path)
                                    <a href="{{ route('care-guides.download', $plant->careGuide) }}"
                                       class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                        📄 Download Care Guide PDF
                                    </a>
                                @endif

                                @can('manage care guides')
                                    <a href="{{ route('care-guides.edit', $plant->careGuide) }}"
                                       class="mt-4 ml-2 inline-block bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                                        Edit Care Guide
                                    </a>
                                @endcan
                            </div>
                        @else
                            @can('manage care guides')
                                <div class="mt-8">
                                    <a href="{{ route('care-guides.create', $plant) }}"
                                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                        Add Care Guide
                                    </a>
                                </div>
                            @endcan
                        @endif

                        @can('manage plants')
                            <div class="mt-4 pt-4 border-t">
                                <a href="{{ route('plants.edit', $plant) }}"
                                   class="text-blue-600 hover:text-blue-800">Edit Plant</a>

                                <form action="{{ route('plants.destroy', $plant) }}" method="POST" class="inline ml-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800"
                                            onclick="return confirm('Are you sure?')">
                                        Delete Plant
                                    </button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>

                <!-- Related Plants -->
                @if($relatedPlants->count() > 0)
                    <div class="mt-12">
                        <h3 class="text-2xl font-bold mb-6">You May Also Like</h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            @foreach($relatedPlants as $related)
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="font-semibold">{{ $related->name }}</h4>
                                    <p class="text-green-600 font-bold">${{ number_format($related->price, 2) }}</p>
                                    <a href="{{ route('plants.show', $related) }}"
                                       class="mt-2 inline-block text-green-600 hover:text-green-800">
                                        View Plant →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
