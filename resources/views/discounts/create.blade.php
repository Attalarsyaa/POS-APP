<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ isset($discount) ? 'Edit Diskon' : 'Tambah Diskon Baru' }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-xl">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">{{ isset($discount) ? 'Edit' : 'Buat' }} Diskon</h3>
                </div>

                <form action="{{ isset($discount) ? route('discounts.update', $discount) : route('discounts.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @if (isset($discount))
                        @method('PUT')
                    @endif

                    @if ($errors->any())
                        <div class="rounded-lg bg-red-900 p-4 border border-red-700">
                            <p class="text-red-300 font-medium mb-2">❌ Terjadi kesalahan:</p>
                            <ul class="text-red-300 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Diskon -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                                Nama Diskon <span class="text-red-400">*</span>
                            </label>
                            <input type="text" id="name" name="name" required value="{{ old('name', $discount->name ?? '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Kode Diskon -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-300 mb-2">
                                Kode Diskon <span class="text-red-400">*</span>
                            </label>
                            <input type="text" id="code" name="code" required value="{{ old('code', $discount->code ?? '') }}" placeholder="DISKON2026" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Tipe Diskon -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-300 mb-2">
                                Tipe Diskon <span class="text-red-400">*</span>
                            </label>
                            <select id="type" name="type" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="percentage" {{ old('type', $discount->type ?? '') == 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                <option value="fixed" {{ old('type', $discount->type ?? '') == 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                            </select>
                        </div>

                        <!-- Nilai Diskon -->
                        <div>
                            <label for="value" class="block text-sm font-medium text-gray-300 mb-2">
                                Nilai Diskon <span class="text-red-400">*</span>
                            </label>
                            <input type="number" id="value" name="value" required min="0" step="0.01" value="{{ old('value', $discount->value ?? '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Min Pembelian -->
                        <div>
                            <label for="min_purchase" class="block text-sm font-medium text-gray-300 mb-2">
                                Min Pembelian (Rp)
                            </label>
                            <input type="number" id="min_purchase" name="min_purchase" min="0" step="0.01" value="{{ old('min_purchase', $discount->min_purchase ?? '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Max Diskon -->
                        <div>
                            <label for="max_discount" class="block text-sm font-medium text-gray-300 mb-2">
                                Max Diskon (Rp)
                            </label>
                            <input type="number" id="max_discount" name="max_discount" min="0" step="0.01" value="{{ old('max_discount', $discount->max_discount ?? '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Limit Penggunaan -->
                        <div>
                            <label for="usage_limit" class="block text-sm font-medium text-gray-300 mb-2">
                                Limit Penggunaan
                            </label>
                            <input type="number" id="usage_limit" name="usage_limit" min="1" value="{{ old('usage_limit', $discount->usage_limit ?? '') }}" placeholder="Kosongkan untuk unlimited" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <!-- Berlaku Untuk -->
                        <div>
                            <label for="applicable_to" class="block text-sm font-medium text-gray-300 mb-2">
                                Berlaku Untuk <span class="text-red-400">*</span>
                            </label>
                            <select id="applicable_to" name="applicable_to" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                <option value="">-- Pilih --</option>
                                <option value="all" {{ old('applicable_to', $discount->applicable_to ?? '') == 'all' ? 'selected' : '' }}>Semua Produk</option>
                                <option value="category" {{ old('applicable_to', $discount->applicable_to ?? '') == 'category' ? 'selected' : '' }}>Kategori Tertentu</option>
                                <option value="product" {{ old('applicable_to', $discount->applicable_to ?? '') == 'product' ? 'selected' : '' }}>Produk Tertentu</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-300 mb-2">
                                Tanggal Mulai <span class="text-red-400">*</span>
                            </label>
                            <input type="date" id="start_date" name="start_date" required value="{{ old('start_date', isset($discount) && $discount->start_date ? $discount->start_date->format('Y-m-d') : '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-300 mb-2">
                                Tanggal Berakhir <span class="text-red-400">*</span>
                            </label>
                            <input type="date" id="end_date" name="end_date" required value="{{ old('end_date', isset($discount) && $discount->end_date ? $discount->end_date->format('Y-m-d') : '') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>
                    </div>

                    <!-- Kategori/Produk Selection -->
                    <div id="categorySelection" class="hidden">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Pilih Kategori
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto p-3 bg-gray-700 rounded border border-gray-600">
                            @foreach ($categories as $category)
                                <label class="flex items-center text-gray-300">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" {{ isset($discount) && $discount->categories->contains($category->id) ? 'checked' : '' }} class="w-4 h-4 rounded">
                                    <span class="ml-2">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div id="productSelection" class="hidden">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Pilih Produk
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto p-3 bg-gray-700 rounded border border-gray-600">
                            @foreach ($products as $product)
                                <label class="flex items-center text-gray-300">
                                    <input type="checkbox" name="products[]" value="{{ $product->id }}" {{ isset($discount) && $discount->products->contains($product->id) ? 'checked' : '' }} class="w-4 h-4 rounded">
                                    <span class="ml-2">{{ $product->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="flex items-center text-gray-300">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $discount->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded">
                            <span class="ml-2 font-medium">Aktifkan Diskon</span>
                        </label>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3 pt-4 border-t border-gray-700">
                        <button type="submit" class="flex-1 px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded transition">
                            ✓ {{ isset($discount) ? 'Perbarui' : 'Buat' }} Diskon
                        </button>
                        <a href="{{ route('discounts.index') }}" class="flex-1 px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded transition text-center">
                            ✕ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('applicable_to').addEventListener('change', function() {
            document.getElementById('categorySelection').classList.toggle('hidden', this.value !== 'category');
            document.getElementById('productSelection').classList.toggle('hidden', this.value !== 'product');
        });

        // Initialize on page load
        document.getElementById('applicable_to').dispatchEvent(new Event('change'));
    </script>
</x-app-layout>
