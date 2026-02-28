<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Detail Transaksi
            </h2>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-white">{{ $transaction->transaction_number }}</h3>
                        <p class="text-gray-400 text-sm">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div class="text-right">
                        @switch($transaction->status)
                            @case('completed')
                                <span class="px-3 py-1 bg-green-900 text-green-300 rounded font-medium">✓ Selesai</span>
                                @break
                            @case('draft')
                                <span class="px-3 py-1 bg-yellow-900 text-yellow-300 rounded font-medium">📝 Draft</span>
                                @break
                            @case('cancelled')
                                <span class="px-3 py-1 bg-red-900 text-red-300 rounded font-medium">✗ Dibatalkan</span>
                                @break
                            @case('refunded')
                                <span class="px-3 py-1 bg-orange-900 text-orange-300 rounded font-medium">↩️ Refund</span>
                                @break
                        @endswitch
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Transaction Info -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Kasir</label>
                            <p class="text-white">{{ $transaction->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Pelanggan</label>
                            <p class="text-white">{{ $transaction->customer->name ?? 'Walk-in Customer' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Metode Pembayaran</label>
                            <p class="text-white capitalize">{{ str_replace('_', ' ', $transaction->payment_method) }}</p>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="border-t border-gray-600 pt-6">
                        <h4 class="text-lg font-semibold text-white mb-4">Barang/Produk</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-300">Produk</th>
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-300">Qty</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-300">Harga Unit</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-300">Diskon</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-300">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700">
                                    @foreach ($transaction->details as $detail)
                                        <tr class="hover:bg-gray-700">
                                            <td class="px-4 py-3 text-sm text-white">{{ $detail->product->name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-300 text-center">{{ $detail->quantity }}</td>
                                            <td class="px-4 py-3 text-sm text-white text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-sm text-white text-right">Rp {{ number_format($detail->discount_per_item, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-sm text-white font-semibold text-right">Rp {{ number_format($detail->line_total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="border-t border-gray-600 pt-6">
                        <div class="max-w-sm ml-auto space-y-3">
                            <div class="flex justify-between text-gray-300">
                                <span>Subtotal:</span>
                                <span class="text-white">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                            </div>
                            
                            @if ($transaction->discount > 0)
                                <div class="flex justify-between text-gray-300">
                                    <span>Diskon:</span>
                                    <span class="text-red-400">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            @if ($transaction->tax > 0)
                                <div class="flex justify-between text-gray-300">
                                    <span>Pajak:</span>
                                    <span class="text-white">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between text-lg font-semibold border-t border-gray-600 pt-3 text-white">
                                <span>Total:</span>
                                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-gray-300 pt-2">
                                <span>Jumlah Bayar:</span>
                                <span class="text-white">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
                            </div>

                            @if ($transaction->change > 0)
                                <div class="flex justify-between text-lg font-semibold text-green-400 bg-gray-700 px-4 py-2 rounded">
                                    <span>Kembalian:</span>
                                    <span>Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
                                </div>
                            @elseif ($transaction->change < 0)
                                <div class="flex justify-between text-lg font-semibold text-red-400 bg-gray-700 px-4 py-2 rounded">
                                    <span>Kurang Bayar:</span>
                                    <span>Rp {{ number_format(abs($transaction->change), 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Notes -->
                    @if ($transaction->notes)
                        <div class="border-t border-gray-600 pt-6">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Catatan</label>
                            <p class="text-gray-300">{{ $transaction->notes }}</p>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3 pt-6 border-t border-gray-600">
                        @if ($transaction->status === 'draft')
                            <a href="{{ route('transactions.edit', $transaction) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                                ✏️ Edit
                            </a>
                        @endif
                        
                        <a href="{{ route('transactions.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                            ← Kembali
                        </a>

                        <button onclick="window.print()" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-medium ml-auto">
                            🖨️ Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
