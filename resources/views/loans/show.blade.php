@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="mb-6">
    <a href="{{ route('loans.myloans') }}" class="text-blue-600 hover:text-blue-700">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Detail Peminjaman</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Loan Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-gray-800">Informasi Peminjaman</h3>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Alat yang Dipinjam</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->equipment->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Kategori</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->equipment->category->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Jumlah</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->quantity }} unit</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Peminjaman</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->loan_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Batas Pengembalian</p>
                    <p class="text-gray-800 font-semibold">
                        {{ $loan->due_date->format('d M Y') }}
                        @if($loan->isOverdue())
                        <span class="text-red-600 text-xs font-bold">
                            <i class="fas fa-exclamation-circle"></i> OVERDUE
                        </span>
                        @endif
                    </p>
                </div>
                @if($loan->return_date)
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Pengembalian</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->return_date->format('d M Y') }}</p>
                </div>
                @endif
            </div>

            @if($loan->notes)
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm">Catatan</p>
                <p class="text-gray-800">{{ $loan->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Borrower Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Data Peminjam</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Nama</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Email</p>
                    <p class="text-gray-800">{{ $loan->user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Telepon</p>
                    <p class="text-gray-800">{{ $loan->user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Departemen</p>
                    <p class="text-gray-800">{{ $loan->user->department ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Approval Info -->
        @if($loan->approver)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Persetujuan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Disetujui oleh</p>
                    <p class="text-gray-800 font-semibold">{{ $loan->approver->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Persetujuan</p>
                    <p class="text-gray-800">{{ $loan->approved_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-4">
        <!-- Status Card -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-4">Status</h3>
            <div class="text-center py-4">
                @switch($loan->status)
                    @case('pending')
                        <div class="text-4xl text-yellow-600 mb-2"><i class="fas fa-hourglass-half"></i></div>
                        <p class="font-bold text-gray-800">Menunggu Persetujuan</p>
                        <p class="text-xs text-gray-600 mt-2">Admin sedang meninjau pengajuan Anda</p>
                        @break
                    @case('approved')
                        <div class="text-4xl text-blue-600 mb-2"><i class="fas fa-check"></i></div>
                        <p class="font-bold text-gray-800">Disetujui</p>
                        <p class="text-xs text-gray-600 mt-2">Silahkan ambil alat yang telah dipesan</p>
                        @break
                    @case('borrowed')
                        <div class="text-4xl text-purple-600 mb-2"><i class="fas fa-box"></i></div>
                        <p class="font-bold text-gray-800">Sedang Dipinjam</p>
                        <p class="text-xs text-gray-600 mt-2">Harap kembalikan sebelum tanggal batas</p>
                        @break
                    @case('returned')
                        <div class="text-4xl text-green-600 mb-2"><i class="fas fa-check-circle"></i></div>
                        <p class="font-bold text-gray-800">Sudah Dikembalikan</p>
                        <p class="text-xs text-gray-600 mt-2">Terima kasih telah meminjam</p>
                        @break
                    @case('rejected')
                        <div class="text-4xl text-red-600 mb-2"><i class="fas fa-times-circle"></i></div>
                        <p class="font-bold text-gray-800">Ditolak</p>
                        <p class="text-xs text-gray-600 mt-2">Pengajuan tidak disetujui</p>
                        @break
                @endswitch
            </div>
        </div>

        <!-- Return Card -->
        @if($loan->status === 'borrowed' && !$loan->returnRecord)
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <h3 class="font-bold text-gray-800 mb-2">Pengembalian</h3>
            <p class="text-sm text-gray-600 mb-4">Jika Anda siap mengembalikan alat, silahkan pergi ke halaman pengembalian.</p>
            <a href="{{ route('returns.return') }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">
                <i class="fas fa-undo mr-2"></i>Kembalikan Alat
            </a>
        </div>
        @endif

        <!-- Return Receipt -->
        @if($loan->returnRecord)
        <div class="bg-green-50 rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <h3 class="font-bold text-gray-800 mb-2">Pengembalian</h3>
            <p class="text-sm text-gray-600 mb-3">Dikembalikan: {{ $loan->returnRecord->return_date->format('d M Y') }}</p>
            <a href="{{ route('loans.show', $loan) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">
                <i class="fas fa-info-circle mr-1"></i>Lihat detail pengembalian →
            </a>
        </div>
        @endif

        <!-- Admin Actions -->
        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
        <div class="bg-white rounded-lg shadow-md p-6 space-y-2">
            <h3 class="font-bold text-gray-800 mb-3">Aksi Admin</h3>
            
            @if($loan->status === 'pending')
            <form method="POST" action="{{ route('loans.approve', $loan) }}" class="w-full" onsubmit="return confirm('Setujui peminjaman ini?');">
                @csrf
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition font-medium">
                    <i class="fas fa-check mr-2"></i>Setujui
                </button>
            </form>
            <form method="POST" action="{{ route('loans.reject', $loan) }}" class="w-full" onsubmit="return confirm('Tolak peminjaman ini?');">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition font-medium">
                    <i class="fas fa-times mr-2"></i>Tolak
                </button>
            </form>
            @endif

            @if($loan->status === 'approved')
            <form method="POST" action="{{ route('loans.deliver', $loan) }}" class="w-full" onsubmit="return confirm('Serahkan alat kepada peminjam?');">
                @csrf
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">
                    <i class="fas fa-box mr-2"></i>Serahkan Alat
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
