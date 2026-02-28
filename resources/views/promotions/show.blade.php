<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                {{ $promotion->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('promotions.edit', $promotion) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded font-medium text-sm">
                    ✎ Edit
                </a>
                <a href="{{ route('promotions.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded font-medium text-sm">
                    ← Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Detail Card -->
                <div class="lg:col-span-2">
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Detail Promosi</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Nama Promosi</p>
                                <p class="text-white text-lg mt-1">{{ $promotion->name }}</p>
                            </div>

                            @if ($promotion->description)
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Deskripsi</p>
                                    <p class="text-gray-300 text-sm mt-1">{{ $promotion->description }}</p>
                                </div>
                            @endif

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tipe Promosi</p>
                                    <p class="text-white mt-1 capitalize">
                                        @switch($promotion->type)
                                            @case('buy_one_get_one')
                                                🎁 Buy One Get One
                                            @break
                                            @case('bundle')
                                                📦 Bundle/Paket
                                            @break
                                            @case('quantity_discount')
                                                📊 Diskon Kuantitas
                                            @break
                                            @case('seasonal')
                                                🎄 Musiman
                                            @break
                                            @default
                                                {{ $promotion->type }}
                                        @endswitch
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Jumlah Produk</p>
                                    <p class="text-white mt-1 font-semibold">{{ $promotion->products->count() }}</p>
                                </div>
                            </div>

                            <hr class="border-gray-700">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tanggal Mulai</p>
                                    <p class="text-white mt-1">{{ $promotion->start_date->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm font-medium">Tanggal Berakhir</p>
                                    <p class="text-white mt-1">{{ $promotion->end_date->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Card -->
                    @if ($promotion->products->count() > 0)
                        <div class="bg-gray-800 rounded-lg overflow-hidden mt-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Produk dalam Promosi</h3>
                            </div>
                            <div class="divide-y divide-gray-700">
                                @foreach ($promotion->products as $product)
                                    <div class="p-6 hover:bg-gray-700">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="text-white font-semibold">{{ $product->name }}</p>
                                                <p class="text-gray-400 text-sm">{{ $product->category->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-gray-400 text-sm">Diskon</p>
                                                <p class="text-white font-bold">
                                                    {{ $product->pivot->discount_value }}{{ $product->pivot->discount_type === 'percentage' ? '%' : ' Rp' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <p class="text-gray-400 text-xs">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Status Card -->
                <div>
                    <div class="bg-gray-800 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                            <h3 class="text-lg font-semibold text-white">Status</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-gray-400 text-sm font-medium mb-2">Status Aktif</p>
                                @if ($promotion->is_active)
                                    <span class="px-3 py-1 bg-green-900 text-green-300 rounded text-sm font-medium">✓ Aktif</span>
                                @else
                                    <span class="px-3 py-1 bg-red-900 text-red-300 rounded text-sm font-medium">✕ Tidak Aktif</span>
                                @endif
                            </div>

                            <div>
                                <p class="text-gray-400 text-sm font-medium mb-2">Status Berlaku</p>
                                @if ($promotion->isActive())
                                    <span class="px-3 py-1 bg-green-900 text-green-300 rounded text-sm font-medium">✓ Berlaku</span>
                                @else
                                    <span class="px-3 py-1 bg-gray-700 text-gray-400 rounded text-sm font-medium">✕ Tidak Berlaku</span>
                                @endif
                            </div>

                            @php
                                $now = \Carbon\Carbon::now();
                                $daysLeft = $promotion->end_date->diffInDays($now);
                            @endphp

                            <div class="bg-blue-900 p-3 rounded">
                                <p class="text-blue-300 text-xs font-medium">Tersisa</p>
                                <p class="text-white font-bold text-2xl mt-1">{{ max(0, $daysLeft) }}</p>
                                <p class="text-blue-300 text-xs">hari</p>
                            </div>

                            <hr class="border-gray-700">

                            <form action="{{ route('promotions.toggle', $promotion) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 {{ $promotion->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded font-medium text-sm">
                                    {{ $promotion->is_active ? '✕ Nonaktifkan' : '✓ Aktifkan' }}
                                </button>
                            </form>

                            <form action="{{ route('promotions.destroy', $promotion) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus promosi ini?')" class="w-full px-4 py-2 bg-red-700 hover:bg-red-800 text-white rounded font-medium text-sm">
                                    🗑️ Hapus Promosi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
