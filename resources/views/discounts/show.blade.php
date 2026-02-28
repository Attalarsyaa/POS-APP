<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                {{ $discount->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('discounts.edit', $discount) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded font-medium text-sm">
                    ✎ Edit
                </a>
                <a href="{{ route('discounts.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded font-medium text-sm">
                    ← Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Detail Card -->
                <div class="lg:col-span-2">
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Detail Diskon</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Nama</p>
                                    <p class="text-white text-lg mt-1">{{ $discount->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Kode</p>
                                    <p class="text-white font-mono text-lg mt-1">{{ $discount->code }}</p>
                                </div>
                            </div>

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tipe Diskon</p>
                                    <p class="text-white text-lg mt-1">
                                        @if ($discount->type === 'percentage')
                                            <span class="px-2 py-1 bg-blue-900 text-blue-300 rounded text-sm">Persentase (%)</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-900 text-green-300 rounded text-sm">Nominal (Rp)</span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Nilai</p>
                                    <p class="text-white text-lg font-semibold mt-1">
                                        @if ($discount->type === 'percentage')
                                            {{ $discount->value }}%
                                        @else
                                            Rp {{ number_format($discount->value, 0, ',', '.') }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Min Pembelian</p>
                                    <p class="text-white mt-1">{{ $discount->min_purchase ? 'Rp ' . number_format($discount->min_purchase, 0, ',', '.') : 'Tidak ada' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Max Diskon</p>
                                    <p class="text-white mt-1">{{ $discount->max_discount ? 'Rp ' . number_format($discount->max_discount, 0, ',', '.') : 'Tidak ada' }}</p>
                                </div>
                            </div>

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tanggal Mulai</p>
                                    <p class="text-white mt-1">{{ $discount->start_date->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tanggal Berakhir</p>
                                    <p class="text-white mt-1">{{ $discount->end_date->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Berlaku Untuk</p>
                                    <p class="text-white mt-1 capitalize">
                                        @if ($discount->applicable_to === 'all')
                                            Semua Produk
                                        @elseif ($discount->applicable_to === 'category')
                                            Kategori Tertentu
                                        @else
                                            Produk Tertentu
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Limit Penggunaan</p>
                                    <p class="text-white mt-1">
                                        @if ($discount->usage_limit)
                                            {{ $discount->usage_count ?? 0 }} / {{ $discount->usage_limit }}
                                        @else
                                            Unlimited
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products/Categories -->
                    @if ($discount->applicable_to === 'product' && $discount->products->count() > 0)
                        <div class="bg-gray-800 rounded-lg overflow-hidden mt-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Produk yang Berlaku</h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach ($discount->products as $product)
                                        <div class="p-3 bg-gray-700 rounded">
                                            <p class="text-white font-medium">{{ $product->name }}</p>
                                            <p class="text-gray-400 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($discount->applicable_to === 'category' && $discount->categories->count() > 0)
                        <div class="bg-gray-800 rounded-lg overflow-hidden mt-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Kategori yang Berlaku</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-2">
                                    @foreach ($discount->categories as $category)
                                        <div class="p-3 bg-gray-700 rounded">
                                            <p class="text-white font-medium">{{ $category->name }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Status Card -->
                <div>
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Status</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-gray-400 text-sm font-medium mb-2">Status Aktif</p>
                                @if ($discount->is_active)
                                    <span class="px-3 py-1 bg-green-900 text-green-300 rounded text-sm font-medium">✓ Aktif</span>
                                @else
                                    <span class="px-3 py-1 bg-red-900 text-red-300 rounded text-sm font-medium">✕ Tidak Aktif</span>
                                @endif
                            </div>

                            <div>
                                <p class="text-gray-400 text-sm font-medium mb-2">Status Berlaku</p>
                                @if ($discount->isApplicable())
                                    <span class="px-3 py-1 bg-green-900 text-green-300 rounded text-sm font-medium">✓ Berlaku</span>
                                @else
                                    <span class="px-3 py-1 bg-gray-700 text-gray-400 rounded text-sm font-medium">✕ Tidak Berlaku</span>
                                @endif
                            </div>

                            <hr class="border-gray-700">

                            <div>
                                <p class="text-gray-400 text-sm font-medium">Penggunaan</p>
                                <p class="text-white text-2xl font-bold mt-2">{{ $discount->usage_count ?? 0 }}</p>
                                @if ($discount->usage_limit)
                                    <p class="text-gray-400 text-sm mt-1">dari {{ $discount->usage_limit }} penggunaan</p>
                                @else
                                    <p class="text-gray-400 text-sm mt-1">unlimited</p>
                                @endif
                            </div>

                            <hr class="border-gray-700">

                            <form action="{{ route('discounts.toggle', $discount) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 {{ $discount->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded font-medium text-sm">
                                    {{ $discount->is_active ? '✕ Nonaktifkan' : '✓ Aktifkan' }}
                                </button>
                            </form>

                            <form action="{{ route('discounts.destroy', $discount) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus diskon ini?')" class="w-full px-4 py-2 bg-red-700 hover:bg-red-800 text-white rounded font-medium text-sm">
                                    🗑️ Hapus Diskon
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
