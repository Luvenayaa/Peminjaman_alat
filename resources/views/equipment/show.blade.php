@extends('layouts.app')

@section('title', 'Detail Alat')

@section('content')
<div class="mb-6">
    <a href="{{ route('equipment.index') }}" class="text-blue-600 hover:text-blue-700">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">{{ $equipment->name }}</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Alat</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Kategori</p>
                    <p class="text-gray-800 font-semibold">{{ $equipment->category->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Status</p>
                    <p>
                        @switch($equipment->status)
                            @case('active')
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Aktif</span>
                                @break
                            @case('inactive')
                                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full font-medium">Nonaktif</span>
                                @break
                            @case('maintenance')
                                <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">Maintenance</span>
                                @break
                        @endswitch
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Lokasi</p>
                    <p class="text-gray-800 font-semibold">{{ $equipment->location ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Dibuat</p>
                    <p class="text-gray-800 font-semibold">{{ $equipment->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="mt-4">
                <p class="text-gray-600 text-sm">Deskripsi</p>
                <p class="text-gray-800">{{ $equipment->description ?? 'Tidak ada deskripsi' }}</p>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="space-y-4">
        <!-- Stock -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-4">Stok</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Total</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $equipment->quantity }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tersedia</p>
                    <p class="text-3xl font-bold text-green-600">{{ $equipment->available_quantity }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Dipinjam</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $equipment->quantity - $equipment->available_quantity }}</p>
                </div>
            </div>
        </div>

        <!-- Condition -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-4">Kondisi</h3>
            <div class="mb-3">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">{{ $equipment->condition_percentage }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-blue-600 h-3 rounded-full" style="width: {{ $equipment->condition_percentage }}%"></div>
                </div>
            </div>
            <p class="text-xs text-gray-500">Kondisi alat saat ini</p>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <a href="{{ route('equipment.edit', $equipment) }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition mb-3">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form method="POST" action="{{ route('equipment.destroy', $equipment) }}" class="inline w-full" onsubmit="return confirm('Yakin ingin menghapus?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Recent Loans -->
@if($equipment->loans->count() > 0)
<div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-gray-100 px-6 py-4">
        <h3 class="text-lg font-bold text-gray-800">
            <i class="fas fa-history mr-2"></i>Riwayat Peminjaman
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Peminjam</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Peminjaman</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Batas Pengembalian</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($equipment->loans->take(10) as $loan)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 text-sm text-gray-800">{{ $loan->user->name }}</td>
                    <td class="px-6 py-3 text-center text-sm text-gray-800">{{ $loan->quantity }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->due_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-sm">
                        @switch($loan->status)
                            @case('pending')
                                <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Pending</span>
                                @break
                            @case('approved')
                                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full">Disetujui</span>
                                @break
                            @case('borrowed')
                                <span class="text-xs bg-purple-100 text-purple-800 px-3 py-1 rounded-full">Dipinjam</span>
                                @break
                            @case('returned')
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full">Dikembalikan</span>
                                @break
                            @case('rejected')
                                <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full">Ditolak</span>
                                @break
                        @endswitch
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
