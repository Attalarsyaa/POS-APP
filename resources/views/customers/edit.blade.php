<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Edit Pelanggan
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Edit Pelanggan: {{ $customer->name }}</h3>
                </div>

                <form action="{{ route('customers.update', $customer) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama Pelanggan -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Pelanggan *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                            placeholder="Masukkan nama pelanggan" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror"
                                placeholder="contoh@email.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telepon -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Telepon</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('phone') border-red-500 @enderror"
                                placeholder="08xx xxxx xxxx">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-300 mb-2">Alamat</label>
                        <textarea id="address" name="address" rows="3"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('address') border-red-500 @enderror"
                            placeholder="Masukkan alamat lengkap">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Kota -->
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-300 mb-2">Kota/Kabupaten</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $customer->city) }}"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500"
                                placeholder="Jakarta">
                        </div>

                        <!-- Provinsi -->
                        <div>
                            <label for="province" class="block text-sm font-medium text-gray-300 mb-2">Provinsi</label>
                            <input type="text" id="province" name="province" value="{{ old('province', $customer->province) }}"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500"
                                placeholder="DKI Jakarta">
                        </div>

                        <!-- Kode Pos -->
                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-gray-300 mb-2">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500"
                                placeholder="12345">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tipe Pelanggan -->
                        <div>
                            <label for="customer_type" class="block text-sm font-medium text-gray-300 mb-2">Tipe Pelanggan *</label>
                            <select id="customer_type" name="customer_type" required
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500 @error('customer_type') border-red-500 @enderror">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="retail" {{ old('customer_type', $customer->customer_type) == 'retail' ? 'selected' : '' }}>Ritel (Individu)</option>
                                <option value="wholesale" {{ old('customer_type', $customer->customer_type) == 'wholesale' ? 'selected' : '' }}>Grosir (Toko)</option>
                            </select>
                            @error('customer_type')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Limit Kredit -->
                        <div>
                            <label for="credit_limit" class="block text-sm font-medium text-gray-300 mb-2">Limit Kredit (Rp)</label>
                            <input type="number" id="credit_limit" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}" min="0" step="0.01"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500"
                                placeholder="0">
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active) ? 'checked' : '' }} class="form-checkbox bg-gray-700 border-gray-600 text-blue-500">
                            <span class="text-gray-300">Aktif</span>
                        </label>
                    </div>

                    <!-- Tombol -->
                    <div class="flex space-x-4 pt-6 border-t border-gray-600">
                        <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium">
                            ✓ Perbarui Pelanggan
                        </button>
                        <a href="{{ route('customers.show', $customer) }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                            ✕ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
