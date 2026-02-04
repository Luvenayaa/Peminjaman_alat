@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard Admin</h2>
    <p class="text-gray-600 mt-1">Selamat datang, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total User</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-users text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Equipment -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Alat</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_equipment'] }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-lg">
                <i class="fas fa-cube text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <!-- Pending Loans -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Peminjaman Pending</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['pending_loans'] }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-lg">
                <i class="fas fa-hourglass text-2xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <!-- Overdue Loans -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-600 text-sm font-medium">Peminjaman Overdue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['overdue_loans'] }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-lg">
                <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Pending Loans List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
            <h3 class="text-white font-bold text-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>Peminjaman Menunggu Persetujuan
            </h3>
        </div>
        <div class="divide-y">
            @forelse($pendingLoans as $loan)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $loan->equipment->name }}</p>
                        <p class="text-sm text-gray-600">Peminjam: {{ $loan->user->name }}</p>
                    </div>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">
                        {{ $loan->quantity }} unit
                    </span>
                </div>
                <div class="text-xs text-gray-500 mb-3">
                    <i class="fas fa-calendar mr-1"></i>{{ $loan->created_at->diffForHumans() }}
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('loans.approve', $loan) }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded transition">
                            <i class="fas fa-check mr-1"></i>Setujui
                        </button>
                    </form>
                    <form method="POST" action="{{ route('loans.reject', $loan) }}" class="inline" onsubmit="return confirm('Yakin ingin menolak?');">
                        @csrf
                        <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                            <i class="fas fa-times mr-1"></i>Tolak
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-check-circle text-2xl mb-2"></i>
                <p>Tidak ada peminjaman yang menunggu persetujuan</p>
            </div>
            @endforelse
        </div>
        <div class="bg-gray-50 px-6 py-3 text-center border-t">
            <a href="{{ route('loans.pending') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                Lihat semua → 
            </a>
        </div>
    </div>

    <!-- Recent Loans -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <h3 class="text-white font-bold text-lg">
                <i class="fas fa-list mr-2"></i>Peminjaman Terbaru
            </h3>
        </div>
        <div class="divide-y">
            @forelse($recentLoans as $loan)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $loan->equipment->name }}</p>
                        <p class="text-sm text-gray-600">{{ $loan->user->name }}</p>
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
                    <i class="fas fa-calendar mr-1"></i>{{ $loan->loan_date->format('d M Y') }} - {{ $loan->due_date->format('d M Y') }}
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-inbox text-2xl mb-2"></i>
                <p>Belum ada riwayat peminjaman</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
