<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                Manajemen Pengguna
            </h2>
            <a href="{{ route('users.create') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium text-sm">
                ➕ Tambah Pengguna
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

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-900 border border-red-700 text-red-300 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Daftar Pengguna/Kasir</h3>
                </div>
                
                @if ($users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Telepon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Role</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Terdaftar</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach ($users as $user)
                                    <tr class="hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-white font-medium">{{ $user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $user->email }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300">{{ $user->phone ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-2 py-1 rounded text-xs font-medium capitalize
                                                @if($user->role === 'admin') bg-red-900 text-red-300
                                                @elseif($user->role === 'manager') bg-purple-900 text-purple-300
                                                @elseif($user->role === 'cashier') bg-blue-900 text-blue-300
                                                @else bg-green-900 text-green-300
                                                @endif">
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            @if ($user->is_active)
                                                <span class="px-2 py-1 text-xs font-medium bg-green-900 text-green-300 rounded">✓ Aktif</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium bg-red-900 text-red-300 rounded">✗ Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-400">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="flex space-x-2 justify-center">
                                                <a href="{{ route('users.show', $user) }}" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs">
                                                    Lihat
                                                </a>
                                                <a href="{{ route('users.edit', $user) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                                                    Edit
                                                </a>
                                                @if ($user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-700 border-t border-gray-600">
                        {{ $users->links() }}
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <p class="text-gray-400 text-lg mb-4">Belum ada pengguna</p>
                        <a href="{{ route('users.create') }}" class="inline-block px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium">
                            ➕ Tambah Pengguna Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
