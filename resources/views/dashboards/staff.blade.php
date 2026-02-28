<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Staff Warehouse Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="mb-8 bg-emerald-700 rounded-lg p-6">
                <h3 class="text-2xl font-bold text-white">Halo, {{ Auth::user()->name }}! 📦</h3>
                <p class="text-emerald-200 mt-2">Kelola inventaris dan stok barang dengan efisien</p>
            </div>

            <!-- Inventory Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Stock -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Stock</p>
                    <p class="text-3xl font-bold text-white mt-2">2,847</p>
                    <p class="text-green-400 text-xs mt-2 font-semibold">Dalam 348 produk</p>
                </div>

                <!-- Stock Habis -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-400 text-sm font-medium">Stok Habis</p>
                    <p class="text-3xl font-bold text-white mt-2">5</p>
                    <p class="text-red-400 text-xs mt-2 font-semibold">⚠️ Segera pesan</p>
                </div>

                <!-- Stock Minim -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-gray-400 text-sm font-medium">Stok Minim</p>
                    <p class="text-3xl font-bold text-white mt-2">12</p>
                    <p class="text-yellow-400 text-xs mt-2 font-semibold">🔔 Perlu diperhatikan</p>
                </div>

                <!-- Kategori Aktif -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Kategori Aktif</p>
                    <p class="text-3xl font-bold text-white mt-2">8</p>
                    <p class="text-blue-400 text-xs mt-2 font-semibold">Kategori produk</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Low Stock Items -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Produk Stok Rendah</h3>
                    </div>
                    <div class="divide-y divide-gray-700 max-h-96 overflow-y-auto">
                        <!-- Item 1 -->
                        <div class="p-4 hover:bg-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-white">🥛 Susu Cokelat Premium</p>
                                    <p class="text-sm text-gray-400">Stock: 3 unit | Min: 10 unit</p>
                                </div>
                                <span class="px-3 py-1 bg-red-900 text-red-300 rounded-full text-xs font-semibold">⚠️ KRITIS</span>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="p-4 hover:bg-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-white">🍪 Cookies Almond</p>
                                    <p class="text-sm text-gray-400">Stock: 6 unit | Min: 15 unit</p>
                                </div>
                                <span class="px-3 py-1 bg-red-900 text-red-300 rounded-full text-xs font-semibold">⚠️ KRITIS</span>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="p-4 hover:bg-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-white">🧈 Mentega Tawar</p>
                                    <p class="text-sm text-gray-400">Stock: 2 unit | Min: 8 unit</p>
                                </div>
                                <span class="px-3 py-1 bg-red-900 text-red-300 rounded-full text-xs font-semibold">⚠️ KRITIS</span>
                            </div>
                        </div>

                        <!-- Item 4 -->
                        <div class="p-4 hover:bg-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-white">🍚 Beras Putih</p>
                                    <p class="text-sm text-gray-400">Stock: 8 unit | Min: 20 unit</p>
                                </div>
                                <span class="px-3 py-1 bg-yellow-900 text-yellow-300 rounded-full text-xs font-semibold">⚠️ MINIM</span>
                            </div>
                        </div>

                        <!-- Item 5 -->
                        <div class="p-4 hover:bg-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-white">🧂 Garam Halus</p>
                                    <p class="text-sm text-gray-400">Stock: 12 unit | Min: 25 unit</p>
                                </div>
                                <span class="px-3 py-1 bg-yellow-900 text-yellow-300 rounded-full text-xs font-semibold">⚠️ MINIM</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warehouse Actions -->
                <div>
                    <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Manajemen Stok</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="#" class="block w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium text-center text-sm">
                                ➕ Input Barang
                            </a>
                            <a href="#" class="block w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded font-medium text-center text-sm">
                                📤 Keluarkan Barang
                            </a>
                            <a href="#" class="block w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium text-center text-sm">
                                🔍 Stok Opname
                            </a>
                            <a href="#" class="block w-full px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-medium text-center text-sm">
                                📊 Laporan Stok
                            </a>
                        </div>
                    </div>

                    <!-- Stock Movement -->
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Aktivitas Terbaru</h3>
                        </div>
                        <div class="p-4 space-y-2 max-h-48 overflow-y-auto">
                            <div class="text-sm text-gray-400 border-l-2 border-green-500 pl-3 py-1">
                                <p class="font-semibold text-green-400">➕ 20 unit Beras masuk</p>
                                <p class="text-xs">3 jam lalu</p>
                            </div>
                            <div class="text-sm text-gray-400 border-l-2 border-blue-500 pl-3 py-1">
                                <p class="font-semibold text-blue-400">🔄 Stok opname Minggu 1</p>
                                <p class="text-xs">5 jam lalu</p>
                            </div>
                            <div class="text-sm text-gray-400 border-l-2 border-orange-500 pl-3 py-1">
                                <p class="font-semibold text-orange-400">➖ 5 unit Gula keluar</p>
                                <p class="text-xs">7 jam lalu</p>
                            </div>
                            <div class="text-sm text-gray-400 border-l-2 border-purple-500 pl-3 py-1">
                                <p class="font-semibold text-purple-400">✏️ Harga update Telur</p>
                                <p class="text-xs">Kemarin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock by Category -->
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Stok Produk per Kategori</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Jumlah Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Total Stok</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🍔 Makanan Cepat Saji</td>
                                <td class="px-6 py-4 text-sm text-gray-300">42 produk</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">856 unit</td>
                                <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">✓ Aman</span></td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🍰 Makanan Ringan</td>
                                <td class="px-6 py-4 text-sm text-gray-300">58 produk</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">420 unit</td>
                                <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-yellow-900 text-yellow-300 rounded">⚠️ Minim</span></td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🥤 Minuman</td>
                                <td class="px-6 py-4 text-sm text-gray-300">48 produk</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">632 unit</td>
                                <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">✓ Aman</span></td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🍫 Produk Premium</td>
                                <td class="px-6 py-4 text-sm text-gray-300">25 produk</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">86 unit</td>
                                <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs font-medium bg-red-900 text-red-300 rounded">🔴 Kritis</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
