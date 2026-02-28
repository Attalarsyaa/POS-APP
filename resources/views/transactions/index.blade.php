<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Daftar Transaksi
            </h2>
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                ➕ Transaksi Baru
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
                    <h3 class="text-lg font-semibold text-white">Daftar Penjualan/Transaksi</h3>
                </div>
                
                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">No. Transaksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Kasir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Metode Pembayaran</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase">Total</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Waktu</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($transactions as $transaction)
                                    <tr class="hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-white font-mono">{{ $transaction->transaction_number }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $transaction->customer->name ?? 'Walk-in Customer' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">
                                            <span class="px-2 py-1 bg-blue-900 text-blue-300 rounded text-xs capitalize">
                                                {{ str_replace('_', ' ', $transaction->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-semibold text-right">
                                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            @switch($transaction->status)
                                                @case('completed')
                                                    <span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">✓ Selesai</span>
                                                    @break
                                                @case('draft')
                                                    <span class="px-2 py-1 text-xs font-medium bg-yellow-900 text-yellow-300 rounded">📝 Draft</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="px-2 py-1 text-xs font-medium bg-red-900 text-red-300 rounded">✗ Dibatalkan</span>
                                                    @break
                                                @case('refunded')
                                                    <span class="px-2 py-1 text-xs font-medium bg-orange-900 text-orange-300 rounded">↩️ Refund</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-400">
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="flex space-x-2 justify-center">
                                                <a href="{{ route('transactions.show', $transaction) }}" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs">
                                                    Lihat
                                                </a>
                                                @if ($transaction->status === 'draft')
                                                    <a href="{{ route('transactions.edit', $transaction) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                        Edit
                                                    </a>
                                                @endif
                                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?');" style="display:inline;">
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

                    <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                        {{ $transactions->links() }}
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <p class="text-gray-400 text-lg mb-4">Belum ada transaksi</p>
                        <a href="{{ route('transactions.create') }}" class="inline-block px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium">
                            ➕ Buat Transaksi Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
