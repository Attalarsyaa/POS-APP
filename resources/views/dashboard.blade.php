<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-100">
                    <h3 class="text-lg font-semibold mb-2">{{ __("Welcome back!") }}</h3>
                    <p class="text-gray-400">{{ __("You're logged in!") }}</p>
                </div>
            </div>

            <!-- Shortcuts Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Dashboard Shortcut -->
                <a href="{{ route('dashboard') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Dashboard') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Home') }}</p>
                    </div>
                </a>

                <!-- Categories Shortcut -->
                <a href="{{ route('categories.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 3a1 1 0 000 2h6a1 1 0 000-2H7zM4 7a1 1 0 011-1h10a1 1 0 011 1v3a2 2 0 01-2 2H6a2 2 0 01-2-2V7zm12 3V7a3 3 0 00-3-3H5a3 3 0 00-3 3v3a4 4 0 004 4h4v2a2 2 0 11-4 0 1 1 0 10-2 0 4 4 0 108 0V7a1 1 0 100-2h2.586a1 1 0 000 2H15v3a2 2 0 01-2 2h-1v2a1 1 0 11-2 0v-2H8a4 4 0 004-4z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Categories') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Categories') }}</p>
                    </div>
                </a>

                <!-- Products Shortcut -->
                <a href="{{ route('products.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3zm5 16a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Products') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Products') }}</p>
                    </div>
                </a>

                <!-- Customers Shortcut -->
                <a href="{{ route('customers.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Customers') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Customers') }}</p>
                    </div>
                </a>

                <!-- Transactions Shortcut -->
                <a href="{{ route('transactions.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Transactions') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('View Transactions') }}</p>
                    </div>
                </a>

                <!-- Promotions Shortcut -->
                <a href="{{ route('promotions.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-pink-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Promotions') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Promotions') }}</p>
                    </div>
                </a>

                <!-- Discounts Shortcut -->
                <a href="{{ route('discounts.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Discounts') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Discounts') }}</p>
                    </div>
                </a>

                <!-- Stock Shortcut -->
                <a href="{{ route('stock.dashboard') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-cyan-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Stock') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Stock') }}</p>
                    </div>
                </a>

                <!-- Users Shortcut -->
                <a href="{{ route('users.index') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Users') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('Manage Users') }}</p>
                    </div>
                </a>

                <!-- Reports Shortcut -->
                <a href="{{ route('reports.sales') }}" class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></svg>
                        </div>
                        <h4 class="font-semibold text-gray-100">{{ __('Reports') }}</h4>
                        <p class="text-sm text-gray-400 mt-2">{{ __('View Reports') }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
