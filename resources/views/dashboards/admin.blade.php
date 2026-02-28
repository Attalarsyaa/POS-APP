<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="mb-8 bg-blue-700 rounded-lg p-6">
                <h3 class="text-2xl font-bold text-white">Selamat Datang, Admin! ⚙️</h3>
                <p class="text-blue-200 mt-2">Kelola sistem POS dengan mudah dan efisien</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Revenue -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Pendapatan</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp 125.5M</p>
                    <p class="text-green-400 text-xs mt-2">↑ 12% dari bulan lalu</p>
                </div>

                <!-- Total Transactions -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold text-white mt-2">2,456</p>
                    <p class="text-blue-400 text-xs mt-2">↑ 8% dari bulan lalu</p>
                </div>

                <!-- Total Products -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-purple-500">
                    <p class="text-gray-400 text-sm font-medium">Total Produk</p>
                    <p class="text-3xl font-bold text-white mt-2">348</p>
                    <p class="text-purple-400 text-xs mt-2">32 produk aktif baru</p>
                </div>

                <!-- Active Users -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-orange-500">
                    <p class="text-gray-400 text-sm font-medium">Pengguna Aktif</p>
                    <p class="text-3xl font-bold text-white mt-2">8</p>
                    <p class="text-orange-400 text-xs mt-2">2 pengguna baru</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Transactions -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Transaksi Terbaru</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Kasir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                <tr class="hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm font-medium text-white">#TRX001</td>
                                    <td class="px-6 py-4 text-sm text-gray-300">Kasir 1</td>
                                    <td class="px-6 py-4 text-sm text-white font-semibold">Rp 950.000</td>
                                    <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">Selesai</span></td>
                                </tr>
                                <tr class="hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm font-medium text-white">#TRX002</td>
                                    <td class="px-6 py-4 text-sm text-gray-300">Kasir 2</td>
                                    <td class="px-6 py-4 text-sm text-white font-semibold">Rp 1.250.000</td>
                                    <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">Selesai</span></td>
                                </tr>
                                <tr class="hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm font-medium text-white">#TRX003</td>
                                    <td class="px-6 py-4 text-sm text-gray-300">Kasir 1</td>
                                    <td class="px-6 py-4 text-sm text-white font-semibold">Rp 750.000</td>
                                    <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-yellow-900 text-yellow-300 rounded">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Aksi Cepat</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('categories.index') }}" class="block w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium text-center text-sm">
                            📁 Kelola Kategori
                        </a>
                        <a href="{{ route('products.index') }}" class="block w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-center text-sm">
                            📦 Kelola Produk
                        </a>
                        <a href="{{ route('transactions.index') }}" class="block w-full px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-medium text-center text-sm">
                            💰 Kelola Transaksi
                        </a>
                        <a href="{{ route('customers.index') }}" class="block w-full px-4 py-2 bg-pink-600 hover:bg-pink-700 text-white rounded font-medium text-center text-sm">
                            👥 Kelola Pelanggan
                        </a>
                        <a href="{{ route('users.index') }}" class="block w-full px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-medium text-center text-sm">
                            👤 Kelola Pengguna
                        </a>
                        <a href="{{ route('reports.sales') }}" class="block w-full px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded font-medium text-center text-sm">
                            📊 Laporan Penjualan
                        </a>
                        <a href="{{ route('stock.dashboard') }}" class="block w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded font-medium text-center text-sm">
                            📦 Manajemen Stok
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Status Sistem</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <div>
                                <p class="text-sm text-gray-400">Database</p>
                                <p class="text-sm font-semibold text-green-400">✓ Online</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <div>
                                <p class="text-sm text-gray-400">Server</p>
                                <p class="text-sm font-semibold text-green-400">✓ Online</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <div>
                                <p class="text-sm text-gray-400">API</p>
                                <p class="text-sm font-semibold text-green-400">✓ Online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
