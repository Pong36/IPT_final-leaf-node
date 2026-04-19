@extends('layouts.app')

@section('title', 'Reports Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0 space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Reports Dashboard</h1>
            <p class="mt-2 text-gray-500">Operational summary for revenue, inventory, and recent orders.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div class="bg-white shadow rounded-lg p-5"><div class="text-sm text-gray-500">Revenue</div><div class="mt-2 text-2xl font-bold">${{ number_format($totalRevenue, 2) }}</div></div>
            <div class="bg-white shadow rounded-lg p-5"><div class="text-sm text-gray-500">Orders</div><div class="mt-2 text-2xl font-bold">{{ $totalOrders }}</div></div>
            <div class="bg-white shadow rounded-lg p-5"><div class="text-sm text-gray-500">Plants</div><div class="mt-2 text-2xl font-bold">{{ $totalPlants }}</div></div>
            <div class="bg-white shadow rounded-lg p-5"><div class="text-sm text-gray-500">Low Stock</div><div class="mt-2 text-2xl font-bold">{{ $lowStockPlants }}</div></div>
            <div class="bg-white shadow rounded-lg p-5"><div class="text-sm text-gray-500">Out of Stock</div><div class="mt-2 text-2xl font-bold">{{ $outOfStockPlants }}</div></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Orders</h2>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-b-0">
                            <div>
                                <div class="font-medium text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-sm text-gray-500">{{ $order->user->name }} • {{ $order->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</div>
                                <div class="text-sm text-gray-500">{{ $order->status_label }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No orders yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('reports.sales') }}" class="rounded-lg border border-gray-200 p-4 hover:border-green-500 hover:bg-green-50">
                        <div class="font-semibold text-gray-900">Sales Report</div>
                        <div class="mt-1 text-sm text-gray-500">Review revenue and top-selling plants.</div>
                    </a>
                    <a href="{{ route('reports.inventory') }}" class="rounded-lg border border-gray-200 p-4 hover:border-green-500 hover:bg-green-50">
                        <div class="font-semibold text-gray-900">Inventory Report</div>
                        <div class="mt-1 text-sm text-gray-500">Track low-stock and popular inventory.</div>
                    </a>
                    <a href="{{ route('reports.download.sales') }}" class="rounded-lg border border-gray-200 p-4 hover:border-green-500 hover:bg-green-50">
                        <div class="font-semibold text-gray-900">Download Sales PDF</div>
                        <div class="mt-1 text-sm text-gray-500">Export the current sales summary.</div>
                    </a>
                    <a href="{{ route('reports.download.inventory') }}" class="rounded-lg border border-gray-200 p-4 hover:border-green-500 hover:bg-green-50">
                        <div class="font-semibold text-gray-900">Download Inventory PDF</div>
                        <div class="mt-1 text-sm text-gray-500">Export stock alerts and inventory status.</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
