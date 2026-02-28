<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Detail Pelanggan
            </h2>
            <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 bg-gray-800 rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                        <h3 class="text-lg font-semibold text-white">{{ $customer->name }}</h3>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Contact Info -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-400 mb-4">Informasi Kontak</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs text-gray-500">Telepon</label>
                                    <p class="text-white">{{ $customer->phone ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500">Email</label>
                                    <p class="text-white">{{ $customer->email ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="border-t border-gray-600 pt-6">
                            <h4 class="text-sm font-medium text-gray-400 mb-4">Alamat</h4>
                            <div class="space-y-2">
                                <p class="text-white">{{ $customer->address ?? '-' }}</p>
                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-300">
                                    <div>
                                        <span class="text-gray-500">Kota:</span> {{ $customer->city ?? '-' }}
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Provinsi:</span> {{ $customer->province ?? '-' }}
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Kode Pos:</span> {{ $customer->postal_code ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Info -->
                        <div class="border-t border-gray-600 pt-6">
                            <h4 class="text-sm font-medium text-gray-400 mb-4">Informasi Pelanggan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs text-gray-500">Tipe Pelanggan</label>
                                    <p class="text-white capitalize">{{ $customer->customer_type }}</p>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500">Status</label>
                                    <p class="text-white">
                                        @if ($customer->is_active)
                                            <span class="px-2 py-1 bg-green-900 text-green-300 rounded text-xs">Aktif</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-900 text-red-300 rounded text-xs">Nonaktif</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamps -->
                        <div class="border-t border-gray-600 pt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <label class="text-gray-500">Terdaftar</label>
                                    <p class="text-gray-300">{{ $customer->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <label class="text-gray-500">Diperbarui</label>
                                    <p class="text-gray-300">{{ $customer->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3 pt-6 border-t border-gray-600">
                            <a href="{{ route('customers.edit', $customer) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded font-medium">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Credit Info -->
                <div class="space-y-6">
                    <!-- Credit Balance -->
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Kredit</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="text-xs text-gray-500">Limit Kredit</label>
                                <p class="text-xl font-bold text-white">Rp {{ number_format($customer->credit_limit, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Saldo Hutang</label>
                                <p class="text-xl font-bold text-red-400">Rp {{ number_format($customer->outstanding_balance, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-gray-700 px-4 py-3 rounded">
                                <label class="text-xs text-gray-500 block mb-1">Kredit Tersedia</label>
                                <p class="text-2xl font-bold text-green-400">
                                    Rp {{ number_format($customer->credit_limit - $customer->outstanding_balance, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    @if ($customer->transactions->count() > 0)
                        <div class="bg-gray-800 rounded-lg overflow-hidden">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Transaksi Terbaru</h3>
                            </div>
                            <div class="divide-y divide-gray-700">
                                @foreach ($customer->transactions->take(5) as $transaction)
                                    <div class="px-6 py-4 hover:bg-gray-700">
                                        <div class="flex justify-between items-start mb-1">
                                            <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-400 hover:text-blue-300 font-mono text-sm">
                                                {{ $transaction->transaction_number }}
                                            </a>
                                            <span class="text-white font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                        </div>
                                        <p class="text-xs text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
