@extends('layouts.app')

@section('title', 'Pantau Pengembalian')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Pantau Pengembalian</h2>
    <p class="text-gray-600 mt-1">Kelola pengembalian alat dari pengguna</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Peminjam</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Alat</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Dikembalikan</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Rusak</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Pengembalian</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($returns as $return)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $return->loan->user->name }}</p>
                            <p class="text-xs text-gray-600">{{ $return->loan->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $return->loan->equipment->name }}</p>
                            <p class="text-xs text-gray-600">{{ $return->loan->equipment->category->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-center">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">{{ $return->quantity_returned }}</span>
                    </td>
                    <td class="px-6 py-3 text-center">
                        @if($return->quantity_damaged > 0)
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">{{ $return->quantity_damaged }}</span>
                        @else
                        <span class="text-gray-600 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $return->return_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center">
                        @if($return->received_at)
                        <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Diterima</span>
                        @else
                        <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">Menunggu</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-center">
                        @if(!$return->received_at)
                        <a href="{{ route('returns.receive.form', $return) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition">
                            <i class="fas fa-check"></i> Terima
                        </a>
                        @else
                        <a href="{{ route('loans.show', $return->loan) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm transition">
                            <i class="fas fa-eye"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada pengembalian yang menunggu</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white px-6 py-4 border-t border-gray-200">
        {{ $returns->links() }}
    </div>
</div>
@endsection
