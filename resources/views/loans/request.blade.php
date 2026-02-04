@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Ajukan Peminjaman</h2>
    <p class="text-gray-600 mt-1">Buat permintaan peminjaman alat</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <form method="POST" action="{{ route('loans.store') }}" class="space-y-4">
                @csrf

                <!-- Equipment -->
                <div>
                    <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Alat <span class="text-red-500">*</span></label>
                    <select id="equipment_id" name="equipment_id" required onchange="updateEquipmentInfo()" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Alat --</option>
                        @foreach($equipment as $item)
                            @if($item->available_quantity > 0)
                            <option value="{{ $item->id }}" data-available="{{ $item->available_quantity }}" data-category="{{ $item->category->name }}" @selected(request('equipment_id') == $item->id)>
                                {{ $item->name }} ({{ $item->available_quantity }}/{{ $item->quantity }} tersedia)
                            </option>
                            @endif
                        @endforeach
                    </select>
                    @error('equipment_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p id="availableText" class="text-xs text-gray-500 mt-1">Silahkan pilih alat terlebih dahulu</p>
                    @error('quantity')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kembali <span class="text-red-500">*</span></label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" required min="{{ today()->format('Y-m-d') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('due_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Jelaskan tujuan peminjaman atau informasi tambahan</p>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-paper-plane mr-2"></i>Ajukan Peminjaman
                    </button>
                    <a href="{{ route('dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Sidebar -->
    <div class="space-y-4">
        <!-- Rules -->
        <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <h3 class="font-bold text-gray-800 mb-3">Informasi Penting</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li><i class="fas fa-check text-green-600 mr-2"></i>Peminjaman harus disetujui admin</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Batas peminjaman ditentukan saat persetujuan</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Kembalikan tepat waktu untuk menghindari denda</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Laporkan kerusakan segera saat pengembalian</li>
            </ul>
        </div>

        <!-- Equipment Info -->
        <div id="equipmentInfo" class="bg-white rounded-lg shadow-md p-6 hidden">
            <h3 class="font-bold text-gray-800 mb-3">Detail Alat</h3>
            <div id="infoContent" class="space-y-3 text-sm text-gray-700"></div>
        </div>

        <!-- Available Equipment -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-gray-800 mb-3">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>Alat Tersedia
            </h3>
            <div class="space-y-2 text-sm">
                @php
                    $availableCount = $equipment->filter(fn($e) => $e->available_quantity > 0)->count();
                @endphp
                <p class="text-gray-700">
                    <span class="font-semibold text-lg text-blue-600">{{ $availableCount }}</span>
                    <span class="text-gray-600">alat siap dipinjam</span>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function updateEquipmentInfo() {
    const select = document.getElementById('equipment_id');
    const selected = select.options[select.selectedIndex];
    const available = selected.getAttribute('data-available');
    const category = selected.getAttribute('data-category');
    const quantity = document.getElementById('quantity');
    const availableText = document.getElementById('availableText');
    const infoContent = document.getElementById('infoContent');
    const equipmentInfo = document.getElementById('equipmentInfo');

    if (selected.value) {
        quantity.max = available;
        availableText.textContent = `Tersedia: ${available} unit`;
        infoContent.innerHTML = `
            <div>
                <p class="text-gray-600">Kategori</p>
                <p class="font-semibold">${category}</p>
            </div>
            <div>
                <p class="text-gray-600">Stok Tersedia</p>
                <p class="font-semibold text-green-600">${available} unit</p>
            </div>
        `;
        equipmentInfo.classList.remove('hidden');
    } else {
        quantity.max = 999;
        availableText.textContent = 'Silahkan pilih alat terlebih dahulu';
        equipmentInfo.classList.add('hidden');
    }
}
</script>
@endsection
