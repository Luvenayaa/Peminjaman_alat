@extends('layouts.app')

@section('title', 'Kelola Alat')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Kelola Alat</h2>
    <a href="{{ route('equipment.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i>Tambah Alat
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Alat</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Total</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Tersedia</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kondisi</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($equipment as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3">
                        <a href="{{ route('equipment.show', $item) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            {{ $item->name }}
                        </a>
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $item->category->name }}</td>
                    <td class="px-6 py-3 text-center text-sm">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">{{ $item->quantity }}</span>
                    </td>
                    <td class="px-6 py-3 text-center text-sm">
                        @if($item->available_quantity > 0)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full">{{ $item->available_quantity }}</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full">{{ $item->available_quantity }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $item->condition_percentage }}%"></div>
                            </div>
                            <span class="text-xs">{{ $item->condition_percentage }}%</span>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-center">
                        @switch($item->status)
                            @case('active')
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full">Aktif</span>
                                @break
                            @case('inactive')
                                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full">Nonaktif</span>
                                @break
                            @case('maintenance')
                                <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Maintenance</span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('equipment.edit', $item) }}" class="text-blue-600 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('equipment.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada alat</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white px-6 py-4 border-t border-gray-200">
        {{ $equipment->links() }}
    </div>
</div>
@endsection
