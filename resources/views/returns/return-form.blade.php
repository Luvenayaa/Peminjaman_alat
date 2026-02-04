@extends('layouts.app')

@section('title', 'Kembalikan Alat')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Kembalikan Alat</h2>
    <p class="text-gray-600 mt-1">Lakukan pengembalian alat yang sudah dipinjam</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-2">
        @if($loans->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6 space-y-6">
            @foreach($loans as $loan)
            <form method="POST" action="{{ route('returns.store') }}" class="p-4 border border-gray-200 rounded-lg">
                @csrf

                <input type="hidden" name="loan_id" value="{{ $loan->id }}">

                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $loan->equipment->name }}</h3>
                    <p class="text-sm text-gray-600">Kategori: {{ $loan->equipment->category->name }}</p>
                    <p class="text-sm text-gray-600">Dipinjam sejak: {{ $loan->loan_date->format('d M Y') }}</p>
                    <p class="text-sm text-gray-600">Batas pengembalian: {{ $loan->due_date->format('d M Y') }}</p>
                    <p class="text-sm text-gray-600">Jumlah peminjaman: <span class="font-semibold">{{ $loan->quantity }}</span> unit</p>
                </div>

                <!-- Quantity Returned -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="quantity_returned_{{ $loan->id }}" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Dikembalikan <span class="text-red-500">*</span></label>
                        <input type="number" id="quantity_returned_{{ $loan->id }}" name="quantity_returned" value="{{ old('quantity_returned', $loan->quantity) }}" min="0" max="{{ $loan->quantity }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="updateTotal({{ $loan->id }})">
                        @error('quantity_returned')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity_damaged_{{ $loan->id }}" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Rusak <span class="text-red-500">*</span></label>
                        <input type="number" id="quantity_damaged_{{ $loan->id }}" name="quantity_damaged" value="{{ old('quantity_damaged', 0) }}" min="0" max="{{ $loan->quantity }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="updateTotal({{ $loan->id }})">
                        @error('quantity_damaged')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-gray-700">Total harus sama dengan <span class="font-bold">{{ $loan->quantity }}</span> unit</p>
                    <p class="text-sm"><span>Dikembalikan</span>: <span id="total_{{ $loan->id }}" class="font-bold">{{ $loan->quantity }}</span></p>
                </div>

                <!-- Condition -->
                <div class="mb-4">
                    <label for="condition_percentage_{{ $loan->id }}" class="block text-sm font-medium text-gray-700 mb-2">Kondisi Alat (%)</label>
                    <input type="number" id="condition_percentage_{{ $loan->id }}" name="condition_percentage" value="{{ old('condition_percentage', 100) }}" min="0" max="100" step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Notes -->
                <div class="mb-4">
                    <label for="notes_{{ $loan->id }}" class="block text-sm font-medium text-gray-700 mb-2">Catatan Pengembalian</label>
                    <textarea id="notes_{{ $loan->id }}" name="notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Jelaskan kondisi alat atau kerusakan yang terjadi</p>
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-medium">
                    <i class="fas fa-undo mr-2"></i>Kembalikan Alat Ini
                </button>
            </form>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-check-circle text-4xl text-green-600 mb-3"></i>
            <p class="text-gray-700 text-lg">Anda tidak memiliki alat yang dipinjam</p>
            <p class="text-gray-500 mt-2">Semua alat yang Anda pinjam sudah dikembalikan</p>
        </div>
        @endif
    </div>

    <!-- Info Sidebar -->
    <div class="space-y-4">
        <!-- Instructions -->
        <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <h3 class="font-bold text-gray-800 mb-3">Panduan Pengembalian</h3>
            <ol class="space-y-2 text-sm text-gray-700">
                <li><span class="font-bold">1.</span> Periksa kondisi alat</li>
                <li><span class="font-bold">2.</span> Hitung jumlah yang dikembalikan dan rusak</li>
                <li><span class="font-bold">3.</span> Masukkan persentase kondisi</li>
                <li><span class="font-bold">4.</span> Klik tombol kembalikan</li>
                <li><span class="font-bold">5.</span> Tunggu verifikasi dari admin</li>
            </ol>
        </div>

        <!-- Warning -->
        <div class="bg-yellow-50 rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <h3 class="font-bold text-yellow-800 mb-2">⚠️ Perhatian</h3>
            <p class="text-sm text-yellow-700">Pastikan jumlah alat yang dikembalikan + rusak sesuai dengan jumlah yang dipinjam</p>
        </div>

        <!-- Return Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-3">Status Pengembalian</h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-center">
                    <span class="text-blue-600 mr-2"><i class="fas fa-hourglass-half"></i></span>
                    <span class="text-gray-700">Menunggu verifikasi dari admin</span>
                </div>
                <div class="flex items-center">
                    <span class="text-green-600 mr-2"><i class="fas fa-check"></i></span>
                    <span class="text-gray-700">Admin menerima pengembalian</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateTotal(loanId) {
    const returned = parseInt(document.getElementById(`quantity_returned_${loanId}`).value) || 0;
    const damaged = parseInt(document.getElementById(`quantity_damaged_${loanId}`).value) || 0;
    const total = returned + damaged;
    document.getElementById(`total_${loanId}`).textContent = total;
}
</script>
@endsection
