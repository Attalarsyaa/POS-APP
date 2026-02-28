<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Kasir Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="mb-8 bg-cyan-700 rounded-lg p-6">
                <h3 class="text-2xl font-bold text-white">Halo, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-cyan-200 mt-2">Siap melayani pelanggan hari ini?</p>
            </div>

            <!-- Main Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Hari Ini Sales -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Penjualan Hari Ini</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp 8.5M</p>
                    <p class="text-green-400 text-xs mt-2 font-semibold">↑ Dari 25 transaksi</p>
                </div>

                <!-- Transaksi Hari Ini -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Jumlah Transaksi</p>
                    <p class="text-3xl font-bold text-white mt-2">25</p>
                    <p class="text-blue-400 text-xs mt-2 font-semibold">↑ 8 lebih dari kemarin</p>
                </div>

                <!-- Avg Transaction -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-purple-500">
                    <p class="text-gray-400 text-sm font-medium">Rata-rata Transaksi</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp 340K</p>
                    <p class="text-purple-400 text-xs mt-2 font-semibold">Per transaksi</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Transaction Area -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Transaksi Terbaru</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded hover:bg-gray-600">
                                <div>
                                    <p class="font-semibold text-white">#TRX-2025-001</p>
                                    <p class="text-sm text-gray-400">5 items | Tanda tangan digital</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-400">Rp 450.000</p>
                                    <p class="text-xs text-gray-400">10 menit lalu</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded hover:bg-gray-600">
                                <div>
                                    <p class="font-semibold text-white">#TRX-2025-002</p>
                                    <p class="text-sm text-gray-400">3 items | Tunai</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-400">Rp 325.000</p>
                                    <p class="text-xs text-gray-400">25 menit lalu</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded hover:bg-gray-600">
                                <div>
                                    <p class="font-semibold text-white">#TRX-2025-003</p>
                                    <p class="text-sm text-gray-400">2 items | Kartu Kredit</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-400">Rp 185.500</p>
                                    <p class="text-xs text-gray-400">45 menit lalu</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded hover:bg-gray-600">
                                <div>
                                    <p class="font-semibold text-white">#TRX-2025-004</p>
                                    <p class="text-sm text-gray-400">7 items | E-Wallet</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-400">Rp 1.200.000</p>
                                    <p class="text-xs text-gray-400">1 jam lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods & Quick Actions -->
                <div>
                    <!-- Payment Methods -->
                    <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Metode Pembayaran</h3>
                        </div>
                        <div class="p-6 space-y-2">
                            <div class="flex justify-between items-center p-3 bg-green-900 rounded border border-green-700">
                                <span class="text-sm font-medium text-gray-300">Tunai</span>
                                <span class="text-lg font-bold text-green-400">Rp 4.2M</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-blue-900 rounded border border-blue-700">
                                <span class="text-sm font-medium text-gray-300">Kartu Kredit</span>
                                <span class="text-lg font-bold text-blue-400">Rp 2.1M</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-purple-900 rounded border border-purple-700">
                                <span class="text-sm font-medium text-gray-300">E-Wallet</span>
                                <span class="text-lg font-bold text-purple-400">Rp 2.2M</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Aksi Cepat</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="{{ route('transactions.create') }}" class="block w-full px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-medium text-center text-sm">
                                ➕ Transaksi Baru
                            </a>
                            <a href="{{ route('transactions.index') }}" class="block w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded font-medium text-center text-sm">
                                📋 Riwayat Transaksi
                            </a>
                            <a href="#" class="block w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium text-center text-sm">
                                💾 Laporan Harian
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Sellers -->
            <div class="mt-8 bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Produk Terlaris Hari Ini</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Terjual</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Omset</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🍕 Pizza Pepperoni</td>
                                <td class="px-6 py-4 text-sm text-gray-300">12 pcs</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">Rp 1.560.000</td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🍔 Burger Deluxe</td>
                                <td class="px-6 py-4 text-sm text-gray-300">18 pcs</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">Rp 1.440.000</td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-white">🥤 Minuman Segar</td>
                                <td class="px-6 py-4 text-sm text-gray-300">35 pcs</td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">Rp 1.050.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
