<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Kategori') }}
            </h2>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Gambar -->
                @if ($category->image)
                    <div class="mb-6">
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="h-64 w-full object-cover rounded">
                    </div>
                @endif

                <!-- Nama -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Kategori</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->name }}</p>
                </div>

                <!-- Slug -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Slug</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->slug }}</p>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Deskripsi</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->description ?? '-' }}</p>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status</label>
                    <p>
                        @if ($category->is_active)
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                        @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Aktif</span>
                        @endif
                    </p>
                </div>

                <!-- Urutan -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Urutan</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->sort_order }}</p>
                </div>

                <!-- Tanggal Dibuat -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Dibuat</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->created_at->format('d M Y H:i') }}</p>
                </div>

                <!-- Tanggal Diperbarui -->
                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Diperbarui</label>
                    <p class="text-gray-900 dark:text-gray-100">{{ $category->updated_at->format('d M Y H:i') }}</p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2 mb-6">
                    <a 
                        href="{{ route('categories.edit', $category->id) }}" 
                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Edit
                    </a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Hapus
                        </button>
                    </form>
                    <a 
                        href="{{ route('categories.index') }}" 
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Kembali
                    </a>
                </div>

                <!-- Products in this category -->
                @if ($category->products->count() > 0)
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Produk Kategori Ini</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-200 dark:bg-gray-600 border-b">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase">Nama Produk</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase">SKU</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase">Harga</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase">Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                                    @foreach ($category->products as $product)
                                        <tr class="hover:bg-gray-200 dark:hover:bg-gray-600">
                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $product->name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $product->sku }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $product->stock }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
