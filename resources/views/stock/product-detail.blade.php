<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                {{ $product->name }}
            </h2>
            <a href="{{ route('stock.dashboard') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded font-medium text-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Product Info -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Informasi Produk</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Kategori -->
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Kategori</p>
                                <p class="text-white text-lg mt-1">{{ $product->category->name }}</p>
                            </div>

                            <!-- Harga -->
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Harga Unit</p>
                                <p class="text-white text-lg font-semibold mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>

                            <!-- SKU -->
                            <div>
                                <p class="text-gray-400 text-sm font-medium">SKU/Kode</p>
                                <p class="text-white text-sm font-mono mt-1">{{ $product->sku ?? 'N/A' }}</p>
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Deskripsi</p>
                                <p class="text-gray-300 text-sm mt-1">{{ $product->description ?? 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Stats -->
                    <div class="mt-6 bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">📊 Statistik Stok</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Current Stock -->
                            <div class="bg-gray-700 p-4 rounded">
                                <p class="text-gray-400 text-sm font-medium">Stok Saat Ini</p>
                                <p class="text-white text-3xl font-bold mt-2">{{ $product->stock }}</p>
                                <p class="text-gray-400 text-xs mt-1">unit</p>
                            </div>

                            <!-- Reorder Level -->
                            <div class="bg-gray-700 p-4 rounded">
                                <p class="text-gray-400 text-sm font-medium">Level Pemesanan Ulang</p>
                                <p class="text-white text-2xl font-semibold mt-2">{{ $product->reorder_level }}</p>
                                <p class="text-gray-400 text-xs mt-1">unit</p>
                            </div>

                            <!-- Stock Status -->
                            <div class="p-4 rounded {{ $product->stock == 0 ? 'bg-red-900' : ($product->stock <= $product->reorder_level ? 'bg-orange-900' : 'bg-green-900') }}">
                                <p class="text-sm font-medium {{ $product->stock == 0 ? 'text-red-300' : ($product->stock <= $product->reorder_level ? 'text-orange-300' : 'text-green-300') }}">
                                    Status Stok
                                </p>
                                <p class="text-white text-lg font-semibold mt-2">
                                    @if ($product->stock == 0)
                                        🔴 HABIS
                                    @elseif ($product->stock <= $product->reorder_level)
                                        🟠 MINIM - Perlu Pemesanan
                                    @else
                                        🟢 NORMAL - Stok Cukup
                                    @endif
                                </p>
                            </div>

                            <!-- Total Value -->
                            <div class="bg-blue-900 p-4 rounded">
                                <p class="text-blue-300 text-sm font-medium">Nilai Total Stok</p>
                                <p class="text-white text-2xl font-semibold mt-2">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Adjustment Form -->
                    <div class="mt-6">
                        <a href="{{ route('stock.adjust') }}" class="block w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg text-center transition">
                            ➕ Penyesuaian Stok untuk Produk Ini
                        </a>
                    </div>
                </div>

                <!-- Adjustment History -->
                <div class="lg:col-span-2">
                    <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">📋 Riwayat Penyesuaian (30 Hari Terakhir)</h3>
                        </div>

                        @if ($recentAdjustments->count() > 0)
                            <div class="divide-y divide-gray-700">
                                @foreach ($recentAdjustments as $adj)
                                    <div class="p-4 hover:bg-gray-700 transition">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <span class="px-3 py-1 rounded text-xs font-semibold {{ $adj->type === 'in' ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                                                        {{ $adj->type === 'in' ? '📥 MASUK' : '📤 KELUAR' }}
                                                    </span>
                                                    <span class="text-white font-semibold {{ $adj->type === 'in' ? 'text-green-400' : 'text-red-400' }}">
                                                        {{ $adj->type === 'in' ? '+' : '-' }}{{ $adj->quantity }} unit
                                                    </span>
                                                </div>
                                                <p class="text-gray-400 text-sm">{{ ucfirst($adj->reason) }}</p>
                                            </div>
                                            <span class="text-gray-500 text-xs whitespace-nowrap ml-4">
                                                {{ $adj->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between text-xs text-gray-400 mt-2">
                                            <span>📌 {{ $adj->user->name }}</span>
                                            @if ($adj->reference_number)
                                                <span>🔖 {{ $adj->reference_number }}</span>
                                            @endif
                                        </div>

                                        @if ($adj->notes)
                                            <div class="mt-2 p-3 bg-gray-700 rounded text-sm text-gray-300">
                                                <p class="text-gray-400 text-xs font-medium mb-1">Catatan:</p>
                                                {{ $adj->notes }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="px-6 py-12 text-center">
                                <p class="text-gray-400 text-lg">📭 Belum ada riwayat penyesuaian</p>
                            </div>
                        @endif
                    </div>

                    <!-- Summary Statistics -->
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Total Masuk -->
                        <div class="bg-green-900 rounded-lg p-4 border border-green-700">
                            <p class="text-green-300 text-sm font-medium">Total Masuk (30 hari)</p>
                            <p class="text-white text-2xl font-bold mt-2">{{ $totalInMonth ?? 0 }}</p>
                            <p class="text-green-400 text-xs mt-1">unit</p>
                        </div>

                        <!-- Total Keluar -->
                        <div class="bg-red-900 rounded-lg p-4 border border-red-700">
                            <p class="text-red-300 text-sm font-medium">Total Keluar (30 hari)</p>
                            <p class="text-white text-2xl font-bold mt-2">{{ $totalOutMonth ?? 0 }}</p>
                            <p class="text-red-400 text-xs mt-1">unit</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
