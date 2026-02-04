@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Riwayat Peminjaman Saya</h2>
    <p class="text-gray-600 mt-1">Kelola semua peminjaman Anda</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Alat</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Peminjaman</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Batas Pengembalian</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3">
                        <a href="{{ route('equipment.show', $loan->equipment) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            {{ $loan->equipment->name }}
                        </a>
                    </td>
                    <td class="px-6 py-3 text-center text-sm text-gray-800">{{ $loan->quantity }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->equipment->category->name }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-sm">
                        <span class="text-gray-600">{{ $loan->due_date->format('d M Y') }}</span>
                        @if($loan->isOverdue())
                        <span class="text-red-600 font-bold text-xs block">
                            <i class="fas fa-exclamation-circle"></i> OVERDUE
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-center">
                        @switch($loan->status)
                            @case('pending')
                                <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">Pending</span>
                                @break
                            @case('approved')
                                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-medium">Disetujui</span>
                                @break
                            @case('borrowed')
                                <span class="text-xs bg-purple-100 text-purple-800 px-3 py-1 rounded-full font-medium">Dipinjam</span>
                                @break
                            @case('returned')
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Dikembalikan</span>
                                @break
                            @case('rejected')
                                <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium">Ditolak</span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('loans.show', $loan) }}" class="text-blue-600 hover:text-blue-700">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Belum ada riwayat peminjaman</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white px-6 py-4 border-t border-gray-200">
        {{ $loans->links() }}
    </div>
</div>
@endsection
