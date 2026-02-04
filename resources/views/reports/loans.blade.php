@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Laporan Peminjaman</h2>
    <p class="text-gray-600 mt-1">Lihat dan kelola laporan data peminjaman</p>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form method="GET" action="{{ route('reports.loans') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <!-- Status Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="borrowed" @selected(request('status') === 'borrowed')>Dipinjam</option>
                <option value="returned" @selected(request('status') === 'returned')>Dikembalikan</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            </select>
        </div>

        <!-- From Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- To Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Buttons -->
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            <a href="{{ route('reports.loans') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-center transition">
                Reset
            </a>
        </div>
    </form>

    <!-- Export -->
    <div class="mt-4 flex gap-2">
        <form method="POST" action="{{ route('reports.loans.export') }}" class="inline">
            @csrf
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="hidden" name="from_date" value="{{ request('from_date') }}">
            <input type="hidden" name="to_date" value="{{ request('to_date') }}">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-download mr-2"></i>Export CSV
            </button>
        </form>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Peminjam</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Alat</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Peminjaman</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Batas Kembali</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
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
                    <td class="px-6 py-3 text-center font-semibold">{{ $loan->quantity }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->due_date->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center">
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
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada data peminjaman</p>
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
