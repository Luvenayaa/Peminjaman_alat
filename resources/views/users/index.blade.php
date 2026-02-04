@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Kelola User</h2>
    <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i>Tambah User
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Role</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Telepon</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 text-sm text-gray-800 font-medium">{{ $user->name }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-3">
                        @switch($user->role)
                            @case('admin')
                                <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium">Admin</span>
                                @break
                            @case('staff')
                                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-medium">Staff</span>
                                @break
                            @default
                                <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">User</span>
                        @endswitch
                    </td>
                    <td class="px-6 py-3">
                        @if($user->status === 'active')
                            <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Aktif</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $user->phone ?? '-' }}</td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('users.edit', $user) }}" class="text-blue-600 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-2xl mb-2"></i>
                        <p>Tidak ada user</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="bg-white px-6 py-4 border-t border-gray-200">
        {{ $users->links() }}
    </div>
</div>
@endsection
