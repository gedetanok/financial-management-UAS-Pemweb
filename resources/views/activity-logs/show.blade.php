<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('activity-logs.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Activity Log') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Waktu</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $activityLog->created_at->format('d M Y H:i:s') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $activityLog->user?->name ?? 'System' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Action</label>
                            <p class="mt-1">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $activityLog->action_color }}">
                                    {{ strtoupper($activityLog->action) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">IP Address</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $activityLog->ip_address ?? '-' }}</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-500">Model</label>
                            <p class="mt-1 text-sm text-gray-900">{{ class_basename($activityLog->model_type) }}
                                #{{ $activityLog->model_id }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-500">Deskripsi</label>
                        <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-4 rounded-md">{{ $activityLog->description }}
                        </p>
                    </div>

                    <!-- Changes -->
                    @if($activityLog->action === 'update' && $activityLog->changes_description)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Perubahan Detail</label>
                            <div class="bg-gray-50 rounded-md overflow-hidden">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Field</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Nilai Lama</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Nilai Baru</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($activityLog->changes_description as $change)
                                            <tr>
                                                <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $change['field'] }}
                                                </td>
                                                <td class="px-4 py-2 text-sm text-red-600">{{ $change['old'] ?? 'null' }}</td>
                                                <td class="px-4 py-2 text-sm text-green-600">{{ $change['new'] ?? 'null' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Raw Data -->
                    @if($activityLog->old_values || $activityLog->new_values)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($activityLog->old_values)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Old Values</label>
                                    <pre
                                        class="text-xs bg-red-50 p-4 rounded-md overflow-x-auto">{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            @endif
                            @if($activityLog->new_values)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">New Values</label>
                                    <pre
                                        class="text-xs bg-green-50 p-4 rounded-md overflow-x-auto">{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>