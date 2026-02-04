@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-600 mt-1">Selamat datang, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Requests -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Pengajuan</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_requests'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-paper-plane text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Menunggu Persetujuan</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['pending_requests'] }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-lg">
                <i class="fas fa-hourglass text-2xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <!-- Active Loans -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Alat yang Dipinjam</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['active_loans'] }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-lg">
                <i class="fas fa-box text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Overdue -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Melewati Batas</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['overdue_loans'] }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-lg">
                <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Active Loans -->
    @if($activeLoans->count() > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
            <h3 class="text-white font-bold text-lg">
                <i class="fas fa-box mr-2"></i>Alat yang Sedang Dipinjam
            </h3>
        </div>
        <div class="divide-y">
            @foreach($activeLoans as $loan)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $loan->equipment->name }}</p>
                        <p class="text-sm text-gray-600">Kategori: {{ $loan->equipment->category->name }}</p>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-800 px-3 py-1 rounded-full font-medium">
                        {{ $loan->quantity }} unit
                    </span>
                </div>
                <div class="text-xs text-gray-500 mb-2">
                    <i class="fas fa-calendar mr-1"></i>Batas: {{ $loan->due_date->format('d M Y') }}
                    @if($loan->isOverdue())
                    <span class="text-red-600 font-bold ml-2">
                        <i class="fas fa-exclamation-circle"></i> MELEWATI BATAS
                    </span>
                    @endif
                </div>
                <a href="{{ route('loans.show', $loan) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    Lihat detail →
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recent Loans -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <h3 class="text-white font-bold text-lg">
                <i class="fas fa-list mr-2"></i>Riwayat Peminjaman Terbaru
            </h3>
        </div>
        <div class="divide-y">
            @forelse($myLoans as $loan)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $loan->equipment->name }}</p>
                        <p class="text-sm text-gray-600">{{ $loan->equipment->category->name }}</p>
                    </div>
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
                </div>
                <div class="text-xs text-gray-500">
                    <i class="fas fa-calendar mr-1"></i>{{ $loan->loan_date->format('d M Y') }}
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-inbox text-2xl mb-2"></i>
                <p>Belum ada riwayat peminjaman</p>
            </div>
            @endforelse
        </div>
        <div class="bg-gray-50 px-6 py-3 text-center border-t">
            <a href="{{ route('loans.myloans') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                Lihat semua riwayat →
            </a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('loans.request') }}" class="bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg shadow-md p-6 transition transform hover:scale-105">
        <i class="fas fa-plus-circle text-3xl mb-3"></i>
        <h4 class="font-bold text-lg">Ajukan Peminjaman</h4>
        <p class="text-sm mt-2 opacity-90">Lakukan pengajuan peminjaman alat</p>
    </a>

    <a href="{{ route('returns.return') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg shadow-md p-6 transition transform hover:scale-105">
        <i class="fas fa-undo text-3xl mb-3"></i>
        <h4 class="font-bold text-lg">Kembalikan Alat</h4>
        <p class="text-sm mt-2 opacity-90">Kembalikan alat yang sudah dipinjam</p>
    </a>
</div>
@endsection
