<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Manajemen Stok
            </h2>
            <div class="space-x-3">
                <a href="{{ route('stock.adjust') }}" class="inline-block px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                    ➕ Penyesuaian Stok
                </a>
                <a href="{{ route('stock.export') }}" class="inline-block px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-medium text-sm">
                    📥 Export CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Stock Value -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Nilai Total Stok</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</p>
                </div>

                <!-- Low Stock Alert -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-400 text-sm font-medium">Produk Stok Rendah</p>
                    <p class="text-3xl font-bold text-red-400 mt-2">{{ $lowStockProducts->total() }}</p>
                    <p class="text-red-400 text-xs mt-2">Perlu pemesanan ulang</p>
                </div>

                <!-- Total Products -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Produk</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $products->total() }}</p>
                    <p class="text-green-400 text-xs mt-2">Produk aktif</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Low Stock Products -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">⚠️ Produk Stok Rendah/Kritis</h3>
                    </div>
                    
                    @if ($lowStockProducts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Produk</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Stok</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Level Min</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Status</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700">
                                    @foreach ($lowStockProducts as $product)
                                        <tr class="hover:bg-gray-700">
                                            <td class="px-6 py-4 text-sm text-white font-medium">{{ $product->name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-300 text-center">{{ $product->stock }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-300 text-center">{{ $product->reorder_level }}</td>
                                            <td class="px-6 py-4 text-sm text-center">
                                                @if ($product->stock == 0)
                                                    <span class="px-2 py-1 bg-red-900 text-red-300 rounded text-xs font-medium">🔴 HABIS</span>
                                                @else
                                                    <span class="px-2 py-1 bg-orange-900 text-orange-300 rounded text-xs font-medium">🟠 MINIM</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-center">
                                                <a href="{{ route('stock.product-detail', $product) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                            {{ $lowStockProducts->links() }}
                        </div>
                    @else
                        <div class="px-6 py-12 text-center">
                            <p class="text-green-400 text-lg">✓ Semua produk memiliki stok yang cukup</p>
                        </div>
                    @endif
                </div>

                <!-- Recent Adjustments -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Penyesuaian Terbaru</h3>
                    </div>
                    <div class="divide-y divide-gray-700 max-h-96 overflow-y-auto">
                        @forelse ($recentAdjustments as $adj)
                            <div class="px-6 py-4 hover:bg-gray-700">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-white">{{ $adj->product->name }}</span>
                                    <span class="text-xs px-2 py-1 rounded {{ $adj->type === 'in' ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                                        {{ $adj->type === 'in' ? '+' : '-' }}{{ $adj->quantity }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400">{{ $adj->reason }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $adj->created_at->format('d/m/Y H:i') }} - {{ $adj->user->name }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center">
                                <p class="text-gray-400 text-sm">Belum ada penyesuaian</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- All Products Stock Levels -->
            <div class="mt-8 bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Semua Stok Produk</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Kategori</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Stok</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Min Level</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-300">Harga Unit</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-300">Nilai Stok</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm text-white font-medium">
                                        <a href="{{ route('stock.product-detail', $product) }}" class="hover:text-blue-400">
                                            {{ $product->name }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-300">{{ $product->category->name }}</td>
                                    <td class="px-6 py-4 text-sm text-white text-center font-semibold">{{ $product->stock }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-300 text-center">{{ $product->reorder_level }}</td>
                                    <td class="px-6 py-4 text-sm text-white text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-white font-semibold text-right">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        @if ($product->stock == 0)
                                            <span class="px-2 py-1 bg-red-900 text-red-300 rounded text-xs font-medium">Habis</span>
                                        @elseif ($product->stock <= $product->reorder_level)
                                            <span class="px-2 py-1 bg-orange-900 text-orange-300 rounded text-xs font-medium">Minim</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-900 text-green-300 rounded text-xs font-medium">Normal</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
