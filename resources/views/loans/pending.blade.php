@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Persetujuan Peminjaman</h2>
    <p class="text-gray-600 mt-1">Kelola permintaan peminjaman yang masuk</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Peminjam</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Alat</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Pengajuan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Batas Pengembalian</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $loan->user->name }}</p>
                            <p class="text-xs text-gray-600">{{ $loan->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $loan->equipment->name }}</p>
                            <p class="text-xs text-gray-600">{{ $loan->equipment->category->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-center">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">{{ $loan->quantity }}</span>
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->due_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex gap-2 justify-center">
                            <form method="POST" action="{{ route('loans.approve', $loan) }}" class="inline" onsubmit="return confirm('Setujui peminjaman ini?');">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition" title="Setujui">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('loans.reject', $loan) }}" class="inline" onsubmit="return confirm('Tolak peminjaman ini?');">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition" title="Tolak">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <a href="{{ route('loans.show', $loan) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition" title="Lihat detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-check-circle text-2xl mb-2"></i>
                        <p>Tidak ada peminjaman yang menunggu persetujuan</p>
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
