@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Log Aktivitas</h2>
    <p class="text-gray-600 mt-1">Riwayat semua aktivitas dalam sistem</p>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form method="GET" action="{{ route('activity.logs') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- User Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
            <input type="text" name="user_id" placeholder="Cari user..." value="{{ request('user_id') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Action Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Aksi</label>
            <select name="action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Aksi</option>
                <option value="create" @selected(request('action') === 'create')>Buat</option>
                <option value="update" @selected(request('action') === 'update')>Update</option>
                <option value="delete" @selected(request('action') === 'delete')>Hapus</option>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex gap-2 md:col-span-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            <a href="{{ route('activity.logs') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-center transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Waktu</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">User</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Model</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 text-sm text-gray-600">
                        <div>
                            <p class="font-semibold">{{ $log->created_at->format('d M Y') }}</p>
                            <p class="text-xs">{{ $log->created_at->format('H:i:s') }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $log->user->name }}</p>
                            <p class="text-xs text-gray-600">{{ $log->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        @switch($log->action)
                            @case('create')
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Create</span>
                                @break
                            @case('update')
                                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-medium">Update</span>
                                @break
                            @case('delete')
                                <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium">Delete</span>
                                @break
                            @default
                                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full font-medium">{{ $log->action }}</span>
                        @endswitch
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $log->description }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">
                        @if($log->model_type)
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $log->model_type }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $log->ip_address ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada log aktivitas</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white px-6 py-4 border-t border-gray-200">
        {{ $logs->links() }}
    </div>
</div>
@endsection
