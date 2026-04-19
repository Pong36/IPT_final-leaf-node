<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

<div class="py-12">
        <!-- Hero Header -->
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-32 h-32 mb-6 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full shadow-2xl ring-4 ring-white/20">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM21 21a4 4 0 11-8 0 4 4 0 018 0zM29 23a4 4 0 100-8 4 4 0 000 8zM9 19a1 1 0 11-2 0 1 1 0 012 0zM21 15a1 1 0 11-2 0 1 1 0 012 0zM29 21a1 1 0 112 0 1 1 0 01-2 0z" />
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent mb-4">
                    {{ $user->name }}
                </h1>
                <p class="text-xl text-gray-600 mb-2">{{ $user->email }}</p>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    {{ $user->isAdmin() ? 'Admin' : ($user->isBotanist() ? 'Botanist' : 'Customer') }}
                </span>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex border-b border-gray-200">
                <button class="profile-tab active-tab px-1 py-4 text-sm font-medium text-gray-500 bg-white border-b-2 border-green-500">Profile</button>
                <button class="profile-tab px-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-200">Password</button>
                <button class="profile-tab px-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-200">Danger Zone</button>
            </div>

            <!-- Content Cards -->
            <div class="grid lg:grid-cols-3 gap-8 mt-8">
                <!-- Profile Info Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
                        <div class="include-section" data-tab="profile">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <!-- Password Card -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-xl border border-blue-100 p-8">
                        <div class="include-section hidden" data-tab="password">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <!-- Delete Card -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl shadow-xl border border-red-100 p-8">
                        <div class="include-section hidden" data-tab="danger">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.querySelectorAll('.profile-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active
                    document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active-tab', 'text-gray-500', 'bg-white', 'border-green-500'));
                    document.querySelectorAll('.include-section').forEach(s => s.classList.add('hidden'));

                    // Add active
                    this.classList.add('active-tab', 'text-gray-500', 'bg-white', 'border-green-500');
                    const targetTab = this.dataset.tab || this.textContent.trim().toLowerCase().replace(' ', '-');
                    document.querySelector(`[data-tab="${targetTab}"]`).classList.remove('hidden');
                });
            });
        </script>
    </div>

</x-app-layout>
