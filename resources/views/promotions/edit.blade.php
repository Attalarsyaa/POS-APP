<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Edit Promosi: {{ $promotion->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-xl">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Edit Promosi</h3>
                </div>

                <form action="{{ route('promotions.update', $promotion) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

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

                    <!-- Nama Promosi -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                            Nama Promosi <span class="text-red-400">*</span>
                        </label>
                        <input type="text" id="name" name="name" required value="{{ old('name', $promotion->name) }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                            Deskripsi
                        </label>
                        <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">{{ old('description', $promotion->description) }}</textarea>
                    </div>

                    <!-- Tipe Promosi -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-300 mb-3">
                            Tipe Promosi <span class="text-red-400">*</span>
                        </label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 border border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type', $promotion->type) == 'buy_one_get_one' ? 'border-blue-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="buy_one_get_one" {{ old('type', $promotion->type) == 'buy_one_get_one' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">🎁 Buy One Get One</span>
                            </label>
                            <label class="flex items-center p-3 border border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type', $promotion->type) == 'bundle' ? 'border-blue-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="bundle" {{ old('type', $promotion->type) == 'bundle' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">📦 Bundle/Paket</span>
                            </label>
                            <label class="flex items-center p-3 border border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type', $promotion->type) == 'quantity_discount' ? 'border-blue-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="quantity_discount" {{ old('type', $promotion->type) == 'quantity_discount' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">📊 Diskon Kuantitas</span>
                            </label>
                            <label class="flex items-center p-3 border border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type', $promotion->type) == 'seasonal' ? 'border-blue-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="seasonal" {{ old('type', $promotion->type) == 'seasonal' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">🎄 Musiman</span>
                            </label>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-300 mb-2">
                                Tanggal Mulai <span class="text-red-400">*</span>
                            </label>
                            <input type="date" id="start_date" name="start_date" required value="{{ old('start_date', $promotion->start_date->format('Y-m-d')) }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-300 mb-2">
                                Tanggal Berakhir <span class="text-red-400">*</span>
                            </label>
                            <input type="date" id="end_date" name="end_date" required value="{{ old('end_date', $promotion->end_date->format('Y-m-d')) }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        </div>
                    </div>

                    <!-- Produk untuk Promosi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Produk untuk Promosi
                        </label>
                        <div class="space-y-2 max-h-64 overflow-y-auto p-3 bg-gray-700 rounded border border-gray-600">
                            @foreach ($products as $product)
                                <div class="flex items-start p-2 hover:bg-gray-600 rounded">
                                    <input type="checkbox" name="products[]" value="{{ $product->id }}" id="product_{{ $product->id }}" {{ $promotion->products->contains($product->id) ? 'checked' : '' }} class="w-4 h-4 mt-1">
                                    <div class="ml-3 flex-1">
                                        <label for="product_{{ $product->id }}" class="text-white font-medium cursor-pointer">
                                            {{ $product->name }}
                                        </label>
                                        <div class="flex gap-4 mt-1">
                                            <input type="number" name="discount_values[]" placeholder="Nilai" min="0" step="0.01" value="{{ old('discount_values.' . $loop->index, $promotion->products->find($product->id)?->pivot?->discount_value ?? '') }}" class="flex-1 px-2 py-1 bg-gray-800 border border-gray-600 text-white rounded text-sm">
                                            <select name="discount_types[]" class="px-2 py-1 bg-gray-800 border border-gray-600 text-white rounded text-sm">
                                                <option value="percentage" {{ $promotion->products->find($product->id)?->pivot?->discount_type === 'percentage' ? 'selected' : '' }}>%</option>
                                                <option value="fixed" {{ $promotion->products->find($product->id)?->pivot?->discount_type === 'fixed' ? 'selected' : '' }}>Rp</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="flex items-center text-gray-300">
                            <input type="checkbox" name="is_active" value="1" {{ $promotion->is_active ? 'checked' : '' }} class="w-4 h-4 rounded">
                            <span class="ml-2 font-medium">Aktifkan Promosi</span>
                        </label>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3 pt-4 border-t border-gray-700">
                        <button type="submit" class="flex-1 px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded transition">
                            ✓ Perbarui Promosi
                        </button>
                        <a href="{{ route('promotions.index') }}" class="flex-1 px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded transition text-center">
                            ✕ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
