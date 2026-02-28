<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Detail Pengguna
            </h2>
            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">{{ $user->name }}</h3>
                </div>

                <div class="p-6 space-y-6">
                    <!-- User Info -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-400 mb-4">Informasi Pengguna</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-xs text-gray-500">Nama Lengkap</label>
                                <p class="text-white">{{ $user->name }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Email</label>
                                <p class="text-white break-all">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Telepon</label>
                                <p class="text-white">{{ $user->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Role/Peran</label>
                                <p class="text-white mt-1">
                                    <span class="px-3 py-1 rounded text-sm font-medium capitalize
                                        @if($user->role === 'admin') bg-red-900 text-red-300
                                        @elseif($user->role === 'manager') bg-purple-900 text-purple-300
                                        @elseif($user->role === 'cashier') bg-blue-900 text-blue-300
                                        @else bg-green-900 text-green-300
                                        @endif">
                                        {{ $user->role }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="border-t border-gray-600 pt-6">
                        <h4 class="text-sm font-medium text-gray-400 mb-4">Status</h4>
                        <div>
                            @if ($user->is_active)
                                <span class="px-4 py-2 bg-green-900 text-green-300 rounded text-sm font-medium">✓ Aktif - Dapat Login</span>
                            @else
                                <span class="px-4 py-2 bg-red-900 text-red-300 rounded text-sm font-medium">✗ Nonaktif - Tidak Dapat Login</span>
                            @endif
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="border-t border-gray-600 pt-6">
                        <h4 class="text-sm font-medium text-gray-400 mb-4">Tanggal</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <label class="text-gray-500">Terdaftar</label>
                                <p class="text-gray-300">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <label class="text-gray-500">Diperbarui</label>
                                <p class="text-gray-300">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3 pt-6 border-t border-gray-600">
                        <a href="{{ route('users.edit', $user) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                            ✏️ Edit
                        </a>
                        @if ($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded font-medium">
                                    🗑️ Hapus
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('users.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium ml-auto">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Role Information -->
            <div class="mt-6 bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Deskripsi Role: {{ ucfirst($user->role) }}</h3>
                </div>
                <div class="p-6">
                    @switch($user->role)
                        @case('admin')
                            <p class="text-gray-300">
                                <strong class="text-white">Admin</strong> memiliki akses penuh ke semua fitur sistem, termasuk:
                            </p>
                            <ul class="mt-3 ml-4 space-y-2 text-gray-300 list-disc">
                                <li>Manajemen kategori dan produk</li>
                                <li>Manajemen transaksi dan pelanggan</li>
                                <li>Lihat laporan penjualan lengkap</li>
                                <li>Manajemen pengguna dan role</li>
                                <li>Akses ke semua fitur sistem</li>
                            </ul>
                            @break
                        @case('manager')
                            <p class="text-gray-300">
                                <strong class="text-white">Manager</strong> dapat mengelola dan melihat laporan bisnis:
                            </p>
                            <ul class="mt-3 ml-4 space-y-2 text-gray-300 list-disc">
                                <li>Melihat laporan penjualan dan analitik</li>
                                <li>Melihat data transaksi</li>
                                <li>Melihat data pelanggan</li>
                                <li>Export laporan</li>
                            </ul>
                            @break
                        @case('cashier')
                            <p class="text-gray-300">
                                <strong class="text-white">Cashier/Kasir</strong> menangani transaksi penjualan:
                            </p>
                            <ul class="mt-3 ml-4 space-y-2 text-gray-300 list-disc">
                                <li>Membuat transaksi penjualan</li>
                                <li>Melihat riwayat transaksi sendiri</li>
                                <li>Melihat daftar produk dan pelanggan</li>
                            </ul>
                            @break
                        @case('staff')
                            <p class="text-gray-300">
                                <strong class="text-white">Staff/Warehouse</strong> mengelola inventori:
                            </p>
                            <ul class="mt-3 ml-4 space-y-2 text-gray-300 list-disc">
                                <li>Melihat stok produk</li>
                                <li>Melihat level stok dan peringatan</li>
                                <li>Melihat data kategori</li>
                            </ul>
                            @break
                    @endswitch
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
