@extends('layouts.app')

@section('title', 'Laporan Alat')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Laporan Alat</h2>
    <p class="text-gray-600 mt-1">Data lengkap semua peralatan dalam sistem</p>
</div>

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-gray-800">Filter & Export</h3>
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-print mr-2"></i>Cetak
        </button>
    </div>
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
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Dipinjam</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kondisi</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Lokasi</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($equipment as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 text-sm text-gray-800 font-medium">{{ $item->name }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $item->category->name }}</td>
                    <td class="px-6 py-3 text-center">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">{{ $item->quantity }}</span>
                    </td>
                    <td class="px-6 py-3 text-center">
                        @if($item->available_quantity > 0)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">{{ $item->available_quantity }}</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">{{ $item->available_quantity }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-center">
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">{{ $item->quantity - $item->available_quantity }}</span>
                    </td>
                    <td class="px-6 py-3 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $item->condition_percentage }}%"></div>
                            </div>
                            <span class="text-xs">{{ $item->condition_percentage }}%</span>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $item->location ?? '-' }}</td>
                    <td class="px-6 py-3 text-center">
                        @switch($item->status)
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
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada data alat</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@section('extra-css')
<style>
    @media print {
        .bg-blue-600,
        .bg-gray-300,
        button {
            display: none;
        }
        table {
            width: 100%;
        }
    }
</style>
@endsection
@endsection
