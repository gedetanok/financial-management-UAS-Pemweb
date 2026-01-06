<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title">Activity Log</h2>
            <p class="text-gray-500 text-sm mt-1">Pantau semua aktivitas dalam sistem</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter -->
            <div class="card-modern p-6 mb-6">
                <form method="GET" action="{{ route('activity-logs.index') }}" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                        <select name="action" class="select-modern">
                            <option value="">Semua</option>
                            <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
                            <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
                            <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="input-modern">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="input-modern">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('activity-logs.index') }}" class="btn-secondary">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Activity Logs Table -->
            <div class="card-modern overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Deskripsi</th>
                                <th>IP Address</th>
                                <th class="text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td class="whitespace-nowrap text-sm text-gray-600">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $log->created_at->format('d M Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap text-sm">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-7 h-7 rounded-full bg-gradient-to-br from-gray-400 to-gray-500 flex items-center justify-center">
                                                <span
                                                    class="text-white text-xs font-medium">{{ substr($log->user?->name ?? 'S', 0, 1) }}</span>
                                            </div>
                                            <span
                                                class="font-medium text-gray-900">{{ $log->user?->name ?? 'System' }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span
                                            class="badge {{ $log->action === 'create' ? 'badge-create' : ($log->action === 'update' ? 'badge-update' : 'badge-delete') }}">
                                            {{ strtoupper($log->action) }}
                                        </span>
                                    </td>
                                    <td class="text-sm text-gray-500 max-w-md truncate">
                                        {{ Str::limit($log->description, 60) }}
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-gray-500">
                                        <code
                                            class="px-2 py-1 bg-gray-100 rounded text-xs">{{ $log->ip_address ?? '-' }}</code>
                                    </td>
                                    <td class="whitespace-nowrap text-right">
                                        <a href="{{ route('activity-logs.show', $log) }}"
                                            class="link-primary text-sm flex items-center justify-end gap-1">
                                            Detail
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-gray-500">Belum ada activity log</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($logs->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>