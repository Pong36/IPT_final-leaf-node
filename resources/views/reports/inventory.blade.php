@extends('layouts.app')

@section('title', 'Inventory Report')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Inventory Report</h1>
                <p class="mt-2 text-gray-500">Inventory health, stock alerts, and demand trends.</p>
            </div>
<div class="flex gap-3">
                <a href="{{ route('reports.download.inventory') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Download PDF
                </a>
                <form action="{{ route('reports.send-inventory-email') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                        Send Email
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Inventory by Light Level</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Light Level</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Plants</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Total Stock</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Low Stock</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Out of Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($inventoryByLight as $row)
                            <tr>
                                <td class="px-4 py-3">{{ ucfirst($row->light_level) }}</td>
                                <td class="px-4 py-3">{{ $row->total_plants }}</td>
                                <td class="px-4 py-3">{{ $row->total_stock }}</td>
                                <td class="px-4 py-3">{{ $row->low_stock }}</td>
                                <td class="px-4 py-3">{{ $row->out_of_stock }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-3 text-gray-500">No inventory summary found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Low Stock Plants</h2>
                <div class="space-y-3">
                    @forelse($lowStockPlants as $plant)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-b-0">
                            <span class="text-gray-900">{{ $plant->name }}</span>
                            <span class="font-semibold text-amber-600">{{ $plant->stock_quantity }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500">No low-stock plants right now.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Out of Stock</h2>
                <div class="space-y-3">
                    @forelse($outOfStockPlants as $plant)
                        <div class="border-b border-gray-100 pb-3 last:border-b-0 text-gray-900">{{ $plant->name }}</div>
                    @empty
                        <p class="text-gray-500">Everything currently has stock.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Most Popular Plants</h2>
                <div class="space-y-3">
                    @forelse($popularPlants as $plant)
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="font-medium text-gray-900">{{ $plant->name }}</div>
                            <div class="text-sm text-gray-500">Sold: {{ $plant->total_sold }}</div>
                            <div class="text-sm text-gray-500">Current stock: {{ $plant->stock_quantity }}</div>
                        </div>
                    @empty
                        <p class="text-gray-500">No popularity data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
