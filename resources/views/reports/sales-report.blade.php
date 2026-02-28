<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Laporan Penjualan
            </h2>
            <a href="{{ route('reports.sales.export', ['date_from' => request('date_from'), 'date_to' => request('date_to')]) }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-medium text-sm">
                📥 Export CSV
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Date Filter -->
            <div class="mb-8 bg-gray-800 rounded-lg overflow-hidden p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                    </div>
                    <div>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                            🔍 Filter
                        </button>
                    </div>
                    <div>
                        <a href="{{ route('reports.sales') }}" class="block text-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                            ↺ Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Main Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Revenue -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Pendapatan</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    <p class="text-green-400 text-xs mt-2">{{ $totalTransactions }} transaksi</p>
                </div>

                <!-- Total Transactions -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Jumlah Transaksi</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalTransactions) }}</p>
                    <p class="text-blue-400 text-xs mt-2">Rp {{ number_format($totalSales / max($totalTransactions, 1), 0, ',', '.') }} rata-rata</p>
                </div>

                <!-- Total Tax -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-orange-500">
                    <p class="text-gray-400 text-sm font-medium">Total Pajak</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalTax, 0, ',', '.') }}</p>
                    <p class="text-orange-400 text-xs mt-2">{{ $totalSales > 0 ? round(($totalTax / $totalSales * 100), 2) : 0 }}% dari penjualan</p>
                </div>

                <!-- Total Discount -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-400 text-sm font-medium">Total Diskon</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</p>
                    <p class="text-red-400 text-xs mt-2">{{ $totalSales > 0 ? round(($totalDiscount / $totalSales * 100), 2) : 0 }}% dari penjualan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Daily Sales Chart -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Penjualan Harian</h3>
                    </div>
                    <div class="p-6">
                        @if ($dailySales->count() > 0)
                            <div class="space-y-3">
                                @foreach ($dailySales as $sale)
                                    <div class="flex items-center">
                                        <span class="w-24 text-sm text-gray-300">{{ Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</span>
                                        <div class="flex-1 mx-4">
                                            <div class="w-full bg-gray-700 rounded-full h-8 flex items-center" style="width: {{ min(100, ($sale->revenue / $dailySales->max('revenue')) * 100) }}%">
                                                <span class="text-xs text-white ml-2">{{ $sale->transactions }} transaksi</span>
                                            </div>
                                        </div>
                                        <span class="w-32 text-right text-sm font-semibold text-white">Rp {{ number_format($sale->revenue, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-400 text-center py-8">Tidak ada data penjualan</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Metode Pembayaran</h3>
                    </div>
                    <div class="p-6 space-y-2">
                        @foreach ($paymentMethods as $method)
                            <div class="flex justify-between items-center p-3 bg-gray-700 rounded border-l-4 border-blue-500">
                                <div>
                                    <p class="text-sm font-medium text-white capitalize">{{ str_replace('_', ' ', $method->payment_method) }}</p>
                                    <p class="text-xs text-gray-400">{{ $method->count }} transaksi</p>
                                </div>
                                <p class="text-sm font-semibold text-blue-400">Rp {{ number_format($method->amount, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sales by Category -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Penjualan per Kategori</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Kategori</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Qty</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-300">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($salesByCategory as $category)
                                    <tr class="hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-white">{{ $category->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300 text-center">{{ $category->quantity }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-white text-right">Rp {{ number_format($category->total, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Hourly Distribution -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Distribusi Per Jam</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-2">
                            @forelse ($hourlyDistribution as $hour)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-300 w-12">{{ $hour->hour }}</span>
                                    <div class="flex-1 mx-4">
                                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded h-6 flex items-center px-2" style="width: {{ ($hour->transactions / $hourlyDistribution->max('transactions') * 100) }}%">
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-white w-32 text-right">{{ $hour->transactions }} transaksi</span>
                                </div>
                            @empty
                                <p class="text-gray-400 text-center py-8">Tidak ada data</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">10 Produk Terlaris</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Produk</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Terjual</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-300">Omset</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">%</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($topProducts as $idx => $product)
                                <tr class="hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm text-white font-medium">{{ $idx + 1 }}. {{ $product->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-300 text-center">{{ $product->quantity_sold }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-white text-right">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-center text-blue-400">{{ round(($product->total_revenue / $totalSales * 100), 1) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
