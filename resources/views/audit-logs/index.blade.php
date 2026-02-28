<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-200 leading-tight">
            {{ __('Riwayat Aktivitas') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Section -->
            <div class="mb-8 bg-gray-800 rounded-lg overflow-hidden p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Model</label>
                        <input type="text" name="model" value="{{ request('model') }}" placeholder="Product, Category..." class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Aksi</label>
                        <select name="action" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                            <option value="">Semua Aksi</option>
                            <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Buat</option>
                            <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Ubah</option>
                            <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Hapus</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium mt-6">
                            🔍 Filter
                        </button>
                    </div>
                    <div>
                        <a href="{{ route('audit-logs.index') }}" class="block text-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium mt-6">
                            ↺ Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Audit Logs Table -->
            <div class="bg-gray-800 rounded-lg shadow-md overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-700 border-b border-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($log->action == 'create')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Buat</span>
                                    @elseif ($log->action == 'update')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900 text-yellow-300">Ubah</span>
                                    @elseif ($log->action == 'delete')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-300">Hapus</span>
                                    @else
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-900 text-blue-300">{{ ucfirst($log->action) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $log->model }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">#{{ $log->model_id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('audit-logs.show', $log->id) }}" class="text-blue-400 hover:text-blue-300">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-400">Tidak ada riwayat aktivitas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
