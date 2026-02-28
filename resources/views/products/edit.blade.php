<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Edit Produk: {{ $product->name }}</h3>
                </div>

                <form action="{{ route('products.update', $product) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama Produk -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Produk *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                            placeholder="Masukkan nama produk" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKU -->
                    <div>
                        <label for="sku" class="block text-sm font-medium text-gray-300 mb-2">SKU (Stock Keeping Unit) *</label>
                        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('sku') border-red-500 @enderror"
                            placeholder="Contoh: PROD-001" required>
                        @error('sku')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-300 mb-2">Kategori *</label>
                        <select id="category_id" name="category_id"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('description') border-red-500 @enderror"
                            placeholder="Masukkan deskripsi produk">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Harga -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp) *</label>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('price') border-red-500 @enderror"
                                placeholder="0" required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga Pokok -->
                        <div>
                            <label for="cost" class="block text-sm font-medium text-gray-300 mb-2">Harga Pokok (Rp)</label>
                            <input type="number" id="cost" name="cost" value="{{ old('cost', $product->cost) }}" min="0" step="0.01"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('cost') border-red-500 @enderror"
                                placeholder="0">
                            @error('cost')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label for="stock" class="block text-sm font-medium text-gray-300 mb-2">Stok Awal (unit) *</label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('stock') border-red-500 @enderror"
                                placeholder="0" required>
                            @error('stock')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reorder Level -->
                        <div>
                            <label for="reorder_level" class="block text-sm font-medium text-gray-300 mb-2">Level Pemesanan Ulang (unit)</label>
                            <input type="number" id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" min="0"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500"
                                placeholder="10">
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex space-x-4 pt-6 border-t border-gray-600">
                        <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium">
                            ✓ Perbarui Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                            ✕ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
