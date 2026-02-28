<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Manajemen Diskon
            </h2>
            <a href="{{ route('discounts.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                ➕ Tambah Diskon
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Diskon</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $discounts->total() }}</p>
                </div>

                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Diskon Aktif</p>
                    <p class="text-3xl font-bold text-blue-400 mt-2">{{ $activeCount }}</p>
                </div>

                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-orange-500">
                    <p class="text-gray-400 text-sm font-medium">Diskon Expired</p>
                    <p class="text-3xl font-bold text-orange-400 mt-2">{{ $expiredCount }}</p>
                </div>
            </div>

            <!-- Discounts Table -->
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Daftar Diskon</h3>
                </div>

                @if ($discounts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Nama/Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300">Tipe</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Nilai</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Min Pembelian</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Periode</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Penggunaan</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Status</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($discounts as $discount)
                                    <tr class="hover:bg-gray-700">
                                        <td class="px-6 py-4">
                                            <div>
                                                <p class="text-white font-medium">{{ $discount->name }}</p>
                                                <p class="text-gray-400 text-xs">{{ $discount->code }}</p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300">
                                            @if ($discount->type === 'percentage')
                                                <span class="px-2 py-1 bg-blue-900 text-blue-300 rounded text-xs">%</span>
                                            @else
                                                <span class="px-2 py-1 bg-green-900 text-green-300 rounded text-xs">Rp</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white text-center font-semibold">
                                            @if ($discount->type === 'percentage')
                                                {{ $discount->value }}%
                                            @else
                                                Rp {{ number_format($discount->value, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300 text-center">
                                            {{ $discount->min_purchase ? 'Rp ' . number_format($discount->min_purchase, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300 text-center text-xs">
                                            {{ $discount->start_date->format('d/m') }} - {{ $discount->end_date->format('d/m/y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-300 text-center">
                                            {{ $discount->usage_count ?? 0 }}
                                            @if ($discount->usage_limit)
                                                / {{ $discount->usage_limit }}
                                            @else
                                                / ∞
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            @if ($discount->isApplicable())
                                                <span class="px-2 py-1 bg-green-900 text-green-300 rounded text-xs font-medium">✓ Aktif</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-700 text-gray-400 rounded text-xs font-medium">✕ Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center space-x-2">
                                            <a href="{{ route('discounts.show', $discount) }}" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                Lihat
                                            </a>
                                            <a href="{{ route('discounts.edit', $discount) }}" class="px-2 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded text-xs">
                                                Edit
                                            </a>
                                            <form action="{{ route('discounts.destroy', $discount) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin?')" class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                        {{ $discounts->links() }}
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <p class="text-gray-400 text-lg">📭 Belum ada diskon</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
