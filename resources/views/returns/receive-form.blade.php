@extends('layouts.app')

@section('title', 'Terima Pengembalian')

@section('content')
<div class="mb-6">
    <a href="{{ route('returns.monitor') }}" class="text-blue-600 hover:text-blue-700">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Verifikasi Pengembalian Alat</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Return Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Detail Pengembalian</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600 text-sm">Peminjam</p>
                    <p class="text-gray-800 font-semibold">{{ $return->loan->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Email</p>
                    <p class="text-gray-800">{{ $return->loan->user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Alat</p>
                    <p class="text-gray-800 font-semibold">{{ $return->loan->equipment->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Kategori</p>
                    <p class="text-gray-800">{{ $return->loan->equipment->category->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Jumlah Dipinjam</p>
                    <p class="text-gray-800 font-semibold">{{ $return->loan->quantity }} unit</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Pengembalian</p>
                    <p class="text-gray-800">{{ $return->return_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="border-t pt-4 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Dikembalikan:</span>
                    <span class="font-semibold text-green-600">{{ $return->quantity_returned }} unit</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Rusak:</span>
                    <span class="font-semibold text-red-600">{{ $return->quantity_damaged }} unit</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total:</span>
                    <span class="font-semibold">{{ $return->quantity_returned + $return->quantity_damaged }} unit</span>
                </div>
            </div>

            @if($return->notes)
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm mb-1">Catatan Pengembalian</p>
                <p class="text-gray-800">{{ $return->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Verification Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Verifikasi & Penerimaan</h3>
            
            <form method="POST" action="{{ route('returns.receive', $return) }}" class="space-y-4">
                @csrf

                <!-- Condition Assessment -->
                <div>
                    <label for="condition_percentage" class="block text-sm font-medium text-gray-700 mb-2">Penilaian Kondisi (%)</label>
                    <div class="flex gap-2">
                        <input type="number" id="condition_percentage" name="condition_percentage" value="{{ old('condition_percentage', $return->condition_percentage ?? 100) }}" min="0" max="100" step="0.01" required
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="flex items-center text-gray-600 font-semibold">%</span>
                    </div>
                    <div class="mt-2 flex gap-2">
                        <button type="button" onclick="setCondition(100)" class="text-xs px-3 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200">Baik (100%)</button>
                        <button type="button" onclick="setCondition(75)" class="text-xs px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">Sedang (75%)</button>
                        <button type="button" onclick="setCondition(50)" class="text-xs px-3 py-1 bg-orange-100 text-orange-700 rounded hover:bg-orange-200">Buruk (50%)</button>
                    </div>
                    @error('condition_percentage')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Condition Notes -->
                <div>
                    <label for="condition_notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Kondisi</label>
                    <textarea id="condition_notes" name="condition_notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('condition_notes') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Jelaskan kerusakan atau observasi kondisi alat</p>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition font-medium">
                        <i class="fas fa-check-circle mr-2"></i>Terima Pengembalian
                    </button>
                    <a href="{{ route('returns.monitor') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-4">
        <!-- Equipment Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-4">Alat Saat Ini</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600">Kondisi</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $return->loan->equipment->condition_percentage }}%"></div>
                        </div>
                        <span class="font-semibold text-gray-700">{{ $return->loan->equipment->condition_percentage }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information -->
        <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <h3 class="font-bold text-blue-900 mb-3">Informasi Penting</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li><i class="fas fa-check text-green-600 mr-2"></i>Verifikasi jumlah alat</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Periksa kondisi alat</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Masukkan penilaian kondisi</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Klik tombol terima</li>
            </ul>
        </div>

        <!-- Checklist -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-3">Checklist Verifikasi</h3>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" class="w-4 h-4 rounded">
                    <span class="ml-2 text-sm text-gray-700">Jumlah sesuai</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" class="w-4 h-4 rounded">
                    <span class="ml-2 text-sm text-gray-700">Kondisi diperiksa</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" class="w-4 h-4 rounded">
                    <span class="ml-2 text-sm text-gray-700">Catatan lengkap</span>
                </label>
            </div>
        </div>
    </div>
</div>

<script>
function setCondition(value) {
    document.getElementById('condition_percentage').value = value;
}
</script>
@endsection
