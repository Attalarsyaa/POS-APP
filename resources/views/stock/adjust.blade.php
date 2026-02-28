<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Penyesuaian Stok
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-xl">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Formulir Penyesuaian Stok</h3>
                </div>

                <form action="{{ route('stock.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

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

                    @if (session('success'))
                        <div class="rounded-lg bg-green-900 p-4 border border-green-700">
                            <p class="text-green-300">✓ {{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Produk -->
                    <div>
                        <label for="product_id" class="block text-sm font-medium text-gray-300 mb-2">
                            Produk <span class="text-red-400">*</span>
                        </label>
                        <select id="product_id" name="product_id" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Penyesuaian -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-300 mb-2">
                            Jenis Penyesuaian <span class="text-red-400">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border-2 border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type') == 'in' ? 'border-green-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="in" required {{ old('type') == 'in' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">📥 Stok Masuk</span>
                            </label>
                            <label class="flex items-center p-4 border-2 border-gray-600 rounded cursor-pointer hover:bg-gray-700 {{ old('type') == 'out' ? 'border-red-500 bg-gray-700' : '' }}">
                                <input type="radio" name="type" value="out" required {{ old('type') == 'out' ? 'checked' : '' }} class="w-4 h-4">
                                <span class="ml-3 text-white font-medium">📤 Stok Keluar</span>
                            </label>
                        </div>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-300 mb-2">
                            Jumlah <span class="text-red-400">*</span>
                        </label>
                        <input type="number" id="quantity" name="quantity" min="1" required value="{{ old('quantity') }}" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        <p class="text-gray-400 text-sm mt-1">Masukkan angka positif saja</p>
                    </div>

                    <!-- Alasan -->
                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-300 mb-2">
                            Alasan <span class="text-red-400">*</span>
                        </label>
                        <select id="reason" name="reason" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                            <option value="">-- Pilih Alasan --</option>
                            <option value="pembelian" {{ old('reason') == 'pembelian' ? 'selected' : '' }}>Pembelian Supplier</option>
                            <option value="retur" {{ old('reason') == 'retur' ? 'selected' : '' }}>Retur dari Pelanggan</option>
                            <option value="rusak" {{ old('reason') == 'rusak' ? 'selected' : '' }}>Produk Rusak</option>
                            <option value="hilang" {{ old('reason') == 'hilang' ? 'selected' : '' }}>Produk Hilang</option>
                            <option value="transfer" {{ old('reason') == 'transfer' ? 'selected' : '' }}>Transfer Gudang</option>
                            <option value="opname" {{ old('reason') == 'opname' ? 'selected' : '' }}>Selisih Opname</option>
                            <option value="gratis" {{ old('reason') == 'gratis' ? 'selected' : '' }}>Produk Gratis</option>
                            <option value="lainnya" {{ old('reason') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-300 mb-2">
                            Catatan
                        </label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">{{ old('notes') }}</textarea>
                        <p class="text-gray-400 text-sm mt-1">Informasi tambahan (opsional)</p>
                    </div>

                    <!-- Nomor Referensi -->
                    <div>
                        <label for="reference_number" class="block text-sm font-medium text-gray-300 mb-2">
                            Nomor Referensi
                        </label>
                        <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="contoh: PO-2026-001" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        <p class="text-gray-400 text-sm mt-1">Nomor PO/Invoice/Referensi lainnya (opsional)</p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex gap-3 pt-4 border-t border-gray-700">
                        <button type="submit" class="flex-1 px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded transition">
                            ✓ Simpan Penyesuaian
                        </button>
                        <a href="{{ route('stock.dashboard') }}" class="flex-1 px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded transition text-center">
                            ✕ Batal
                        </a>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-8 bg-blue-900 border border-blue-700 rounded-lg p-4">
                <p class="text-blue-300 font-medium mb-2">ℹ️ Informasi Penyesuaian Stok</p>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• <strong>Stok Masuk:</strong> Untuk menambah stok dari pembelian atau retur</li>
                    <li>• <strong>Stok Keluar:</strong> Untuk mengurangi stok karena rusak, hilang, atau gratis</li>
                    <li>• Tidak boleh mengurangi stok lebih dari stok yang tersedia</li>
                    <li>• Semua penyesuaian tercatat untuk audit trail</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
