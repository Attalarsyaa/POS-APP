<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-200 leading-tight">
                Detail Riwayat Aktivitas
            </h2>
            <a href="{{ route('audit-logs.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Audit Log Details -->
            <div class="bg-gray-800 rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                    <h3 class="text-lg font-semibold text-white">Informasi Aktivitas</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Waktu</p>
                            <p class="text-gray-100 mt-1">{{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm font-medium">User</p>
                            <p class="text-gray-100 mt-1">{{ $log->user?->name ?? 'System' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Model</p>
                            <p class="text-gray-100 mt-1">{{ $log->model }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm font-medium">ID Record</p>
                            <p class="text-gray-100 mt-1">#{{ $log->model_id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Aksi</p>
                            <p class="text-gray-100 mt-1">
                                @if ($log->action == 'create')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Buat</span>
                                @elseif ($log->action == 'update')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900 text-yellow-300">Ubah</span>
                                @elseif ($log->action == 'delete')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-300">Hapus</span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-900 text-blue-300">{{ ucfirst($log->action) }}</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm font-medium">IP Address</p>
                            <p class="text-gray-100 mt-1">{{ $log->ip_address ?? 'N/A' }}</p>
                        </div>
                    </div>

                    @if ($log->changes)
                        <div class="mt-6 pt-6 border-t border-gray-600">
                            <p class="text-gray-400 text-sm font-medium mb-3">Perubahan Data</p>
                            <div class="bg-gray-700 rounded p-4 overflow-auto max-h-96">
                                <pre class="text-gray-300 text-sm">{{ json_encode($log->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
