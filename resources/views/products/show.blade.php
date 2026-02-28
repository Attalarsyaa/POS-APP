<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Detail Produk
            </h2>
            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">{{ $product->name }}</h3>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Product Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Nama Produk</label>
                            <p class="text-white text-lg">{{ $product->name }}</p>
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">SKU</label>
                            <p class="text-white text-lg font-mono">{{ $product->sku }}</p>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Kategori</label>
                            <p class="text-white text-lg">
                                <span class="px-3 py-1 bg-blue-900 text-blue-300 rounded inline-block">
                                    {{ $product->category->name }}
                                </span>
                            </p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Status</label>
                            <p class="text-white text-lg">
                                @if ($product->is_active)
                                    <span class="px-3 py-1 bg-green-900 text-green-300 rounded inline-block">Aktif</span>
                                @else
                                    <span class="px-3 py-1 bg-red-900 text-red-300 rounded inline-block">Nonaktif</span>
                                @endif
                            </p>
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Harga Jual (Rp)</label>
                            <p class="text-white text-lg font-semibold">{{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Harga Pokok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Harga Pokok (Rp)</label>
                            <p class="text-white text-lg font-semibold">{{ number_format($product->cost ?? 0, 0, ',', '.') }}</p>
                        </div>

                        <!-- Margin -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Margin Keuntungan</label>
                            <p class="text-white text-lg font-semibold">
                                @php
                                    $margin = $product->cost ? (($product->price - $product->cost) / $product->price * 100) : 0;
                                @endphp
                                {{ number_format($margin, 2) }}%
                            </p>
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Stok Tersedia</label>
                            <p class="text-white text-lg font-semibold">
                                {{ $product->stock }} unit
                                @if ($product->stock <= $product->reorder_level)
                                    <span class="text-red-400 text-sm ml-2">(⚠️ Stok Rendah)</span>
                                @endif
                            </p>
                        </div>

                        <!-- Reorder Level -->
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Batas Pemesanan Ulang</label>
                            <p class="text-white text-lg">{{ $product->reorder_level }} unit</p>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    @if ($product->description)
                        <div class="border-t border-gray-600 pt-6">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi</label>
                            <p class="text-gray-300">{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Timestamps -->
                    <div class="border-t border-gray-600 pt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Dibuat Pada</label>
                            <p class="text-gray-400 text-sm">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Diubah Pada</label>
                            <p class="text-gray-400 text-sm">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4 pt-6 border-t border-gray-600">
                        <a href="{{ route('products.edit', $product) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded font-medium">
                                🗑️ Hapus
                            </button>
                        </form>
                        <a href="{{ route('products.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
