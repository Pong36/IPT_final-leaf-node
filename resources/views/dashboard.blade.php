<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-8 rounded-xl shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">Admin Dashboard</h2>
                        <p class="text-green-100">Manage plants, orders, reports, and more</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="bg-white text-green-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg">
                        Go to Admin Panel →
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name ?? 'Guest' }}!</h3>
                    <p>This is your user dashboard. Use the navigation for plants, orders, profile. Admin panel button above.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
