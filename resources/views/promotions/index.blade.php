<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Manajemen Promosi
            </h2>
            <a href="{{ route('promotions.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                ➕ Tambah Promosi
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-400 text-sm font-medium">Total Promosi</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $promotions->total() }}</p>
                </div>

                <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm font-medium">Promosi Aktif</p>
                    <p class="text-3xl font-bold text-blue-400 mt-2">{{ $activeCount }}</p>
                </div>
            </div>

            <!-- Promotions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($promotions as $promotion)
                    <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700 hover:border-gray-600">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-semibold text-white">{{ $promotion->name }}</h3>
                                <span class="px-2 py-1 bg-purple-900 text-purple-300 rounded text-xs font-medium">
                                    {{ ucfirst(str_replace('_', ' ', $promotion->type)) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 space-y-3">
                            @if ($promotion->description)
                                <p class="text-gray-300 text-sm">{{ $promotion->description }}</p>
                            @endif

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Periode:</span>
                                <span class="text-white">{{ $promotion->start_date->format('d/m') }} - {{ $promotion->end_date->format('d/m/y') }}</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Produk:</span>
                                <span class="text-white">{{ $promotion->products->count() }}</span>
                            </div>

                            <div class="pt-3 border-t border-gray-700 flex gap-2">
                                <a href="{{ route('promotions.show', $promotion) }}" class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm text-center font-medium">
                                    Lihat
                                </a>
                                <a href="{{ route('promotions.edit', $promotion) }}" class="flex-1 px-3 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded text-sm text-center font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('promotions.destroy', $promotion) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin?')" class="w-full px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-sm font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="px-6 py-2 bg-gray-700 border-t border-gray-600">
                            @if ($promotion->isActive())
                                <span class="text-green-400 text-xs font-medium">✓ Aktif</span>
                            @else
                                <span class="text-gray-400 text-xs font-medium">✕ Tidak Aktif</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-400 text-lg">📭 Belum ada promosi</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($promotions->total() > 0)
                <div class="mt-8 px-6 py-4">
                    {{ $promotions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
