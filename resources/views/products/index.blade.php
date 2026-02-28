<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Kelola Produk
            </h2>
            <a href="{{ route('products.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                ➕ Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-900 border border-green-700 text-green-300 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Daftar Produk</h3>
                </div>
                
                @if ($products->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Nama Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">SKU</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Stok</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-white font-medium">{{ $product->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">
                                            <span class="px-2 py-1 bg-blue-900 text-blue-300 rounded text-xs">
                                                {{ $product->category->name }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $product->sku }}</td>
                                        <td class="px-6 py-4 text-sm text-white font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-sm text-white">{{ $product->stock }} unit</td>
                                        <td class="px-6 py-4 text-sm">
                                            @if ($product->is_active)
                                                <span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">
                                                    ✓ Aktif
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium bg-red-900 text-red-300 rounded">
                                                    ✗ Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('products.show', $product) }}" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs">
                                                    Lihat
                                                </a>
                                                <a href="{{ route('products.edit', $product) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                    Edit
                                                </a>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-700">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="p-8 text-center">
                        <p class="text-gray-400 mb-4">Belum ada produk</p>
                        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm inline-block">
                            ➕ Tambah Produk Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
