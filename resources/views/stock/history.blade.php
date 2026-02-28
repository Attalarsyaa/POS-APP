<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Riwayat Penyesuaian Stok
            </h2>
            <a href="{{ route('stock.dashboard') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded font-medium text-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Daftar Penyesuaian</h3>
                </div>

                @if ($adjustments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700 sticky top-0">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Tanggal & Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Produk</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Tipe</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Alasan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Referensi</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($adjustments as $adj)
                                    <tr class="hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm text-white font-medium">
                                            {{ $adj->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white">
                                            <a href="{{ route('stock.product-detail', $adj->product) }}" class="hover:text-blue-400 underline">
                                                {{ $adj->product->name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            <span class="px-3 py-1 rounded text-xs font-medium {{ $adj->type === 'in' ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                                                {{ $adj->type === 'in' ? '📥 Masuk' : '📤 Keluar' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white text-center font-semibold">
                                            <span class="{{ $adj->type === 'in' ? 'text-green-400' : 'text-red-400' }}">
                                                {{ $adj->type === 'in' ? '+' : '-' }}{{ $adj->quantity }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ ucfirst($adj->reason) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $adj->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-400">
                                            {{ $adj->reference_number ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            <button onclick="showNotes('{{ $adj->id }}', `{{ $adj->notes }}`)" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                Catatan
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                        {{ $adjustments->links() }}
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <p class="text-gray-400 text-lg">📭 Belum ada riwayat penyesuaian stok</p>
                    </div>
                @endif
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <!-- Total Inbound -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Stok Masuk (Hari Ini)</p>
                    <p class="text-3xl font-bold text-green-400 mt-2">{{ $totalInToday ?? 0 }}</p>
                </div>

                <!-- Total Outbound -->
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-400 text-sm font-medium">Total Stok Keluar (Hari Ini)</p>
                    <p class="text-3xl font-bold text-red-400 mt-2">{{ $totalOutToday ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Catatan -->
    <div id="notesModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg max-w-md w-full mx-4 border border-gray-700">
            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                <h3 class="text-lg font-semibold text-white">Catatan Penyesuaian</h3>
            </div>
            <div class="px-6 py-4">
                <p id="notesContent" class="text-gray-300"></p>
            </div>
            <div class="px-6 py-4 bg-gray-700 border-t border-gray-600 flex justify-end">
                <button onclick="closeNotes()" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function showNotes(id, notes) {
            const modal = document.getElementById('notesModal');
            const content = document.getElementById('notesContent');
            content.textContent = notes || 'Tidak ada catatan';
            modal.classList.remove('hidden');
        }

        function closeNotes() {
            document.getElementById('notesModal').classList.add('hidden');
        }

        // Close modal on background click
        document.getElementById('notesModal').addEventListener('click', function(e) {
            if (e.target === this) closeNotes();
        });
    </script>
</x-app-layout>
