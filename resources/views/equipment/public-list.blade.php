@extends('layouts.app')

@section('title', 'Daftar Alat Tersedia')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Daftar Alat Tersedia</h2>
    <p class="text-gray-600 mt-1">Lihat dan ajukan peminjaman alat yang tersedia</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($equipment as $item)
    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 px-6 py-4 text-white">
            <h3 class="font-bold text-lg">{{ $item->name }}</h3>
            <p class="text-sm opacity-90">{{ $item->category->name }}</p>
        </div>
        <div class="p-6">
            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($item->description, 60) }}</p>

            <div class="space-y-3 mb-4">
                <!-- Total -->
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Total Alat:</span>
                    <span class="font-semibold text-gray-800">{{ $item->quantity }}</span>
                </div>

                <!-- Available -->
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Tersedia:</span>
                    @if($item->available_quantity > 0)
                    <span class="font-semibold text-green-600">{{ $item->available_quantity }}</span>
                    @else
                    <span class="font-semibold text-red-600">{{ $item->available_quantity }}</span>
                    @endif
                </div>

                <!-- Condition -->
                <div>
                    <span class="text-gray-600 text-sm">Kondisi:</span>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $item->condition_percentage }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ $item->condition_percentage }}%</span>
                    </div>
                </div>
            </div>

            <!-- Location -->
            <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-600">Lokasi</p>
                <p class="font-semibold text-gray-800">{{ $item->location ?? 'Tidak ada lokasi' }}</p>
            </div>

            <!-- Action Button -->
            @if($item->available_quantity > 0)
            <a href="{{ route('loans.request') }}?equipment_id={{ $item->id }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">
                <i class="fas fa-plus-circle mr-2"></i>Ajukan Peminjaman
            </a>
            @else
            <button disabled class="w-full bg-gray-300 text-gray-600 px-4 py-2 rounded-lg font-medium cursor-not-allowed">
                <i class="fas fa-ban mr-2"></i>Tidak Tersedia
            </button>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <i class="fas fa-inbox text-4xl text-gray-400 mb-3"></i>
        <p class="text-gray-600">Tidak ada alat yang tersedia</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $equipment->links() }}
</div>
@endsection
