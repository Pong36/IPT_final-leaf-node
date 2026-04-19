@extends('layouts.app')

@section('title', 'Sales Report')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Sales Report</h1>
                <p class="mt-2 text-gray-500">Period: {{ \Illuminate\Support\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Illuminate\Support\Carbon::parse($endDate)->format('M d, Y') }}</p>
            </div>
            <form method="GET" class="flex gap-3">
                <input type="date" name="start_date" value="{{ \Illuminate\Support\Carbon::parse($startDate)->format('Y-m-d') }}" class="rounded-md border-gray-300">
                <input type="date" name="end_date" value="{{ \Illuminate\Support\Carbon::parse($endDate)->format('Y-m-d') }}" class="rounded-md border-gray-300">
                <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">Filter</button>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Monthly Sales</h2>
<div class="flex gap-3">
                <a href="{{ route('reports.download.sales', ['start_date' => \Illuminate\Support\Carbon::parse($startDate)->format('Y-m-d'), 'end_date' => \Illuminate\Support\Carbon::parse($endDate)->format('Y-m-d')]) }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Download PDF</a>
                <form action="{{ route('reports.send-sales-email') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                        Send Email
                    </button>
                </form>
            </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Month</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Orders</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($salesByMonth as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row->month }}</td>
                                <td class="px-4 py-3">{{ $row->order_count }}</td>
                                <td class="px-4 py-3">${{ number_format($row->total_revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-3 text-gray-500">No sales found for this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Top Selling Plants</h2>
                <div class="space-y-3">
                    @forelse($topPlants as $plant)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-b-0">
                            <div>
                                <div class="font-medium text-gray-900">{{ $plant->name }}</div>
                                <div class="text-sm text-gray-500">{{ $plant->total_quantity }} items sold</div>
                            </div>
                            <div class="font-semibold text-gray-900">${{ number_format($plant->total_revenue, 2) }}</div>
                        </div>
                    @empty
                        <p class="text-gray-500">No sales data yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Sales by Difficulty</h2>
                <div class="space-y-3">
                    @forelse($salesByDifficulty as $row)
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="font-medium text-gray-900">{{ ucfirst($row->difficulty_level) }}</div>
                            <div class="mt-1 text-sm text-gray-500">Orders: {{ $row->order_count }}</div>
                            <div class="text-sm text-gray-500">Units sold: {{ $row->total_quantity }}</div>
                            <div class="mt-2 font-semibold text-gray-900">${{ number_format($row->total_revenue, 2) }}</div>
                        </div>
                    @empty
                        <p class="text-gray-500">No grouped difficulty data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
