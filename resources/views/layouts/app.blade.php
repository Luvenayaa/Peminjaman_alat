<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Peminjaman Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            transform: translateX(-100%);
        }
    </style>
    @yield('extra-css')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    @if(auth()->check())
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <button onclick="toggleSidebar()" class="lg:hidden mr-4 text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-2xl font-bold">
                        <i class="fas fa-tools mr-2"></i>Peminjaman Alat
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="Avatar" class="w-8 h-8 rounded-full">
                        <span>{{ auth()->user()->name }}</span>
                        <span class="text-xs bg-blue-400 px-2 py-1 rounded">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded transition">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar w-64 bg-white shadow-lg h-screen overflow-y-auto fixed lg:relative z-40">
            <div class="p-6">
                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>

                    @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                    <div class="pt-4">
                        <h3 class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Management</h3>
                        <a href="{{ route('users.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-users mr-2"></i>Kelola User
                        </a>
                        <a href="{{ route('categories.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('categories.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-list mr-2"></i>Kategori
                        </a>
                        <a href="{{ route('equipment.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('equipment.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-cube mr-2"></i>Alat
                        </a>
                    </div>

                    <div class="pt-4">
                        <h3 class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Persetujuan</h3>
                        <a href="{{ route('loans.pending') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('loans.pending') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} relative">
                            <i class="fas fa-check-circle mr-2"></i>Persetujuan Peminjaman
                            @if(\App\Models\Loan::where('status', 'pending')->count() > 0)
                            <span class="absolute right-2 top-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                {{ \App\Models\Loan::where('status', 'pending')->count() }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('returns.monitor') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('returns.monitor') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-undo mr-2"></i>Pantau Pengembalian
                        </a>
                    </div>

                    <div class="pt-4">
                        <h3 class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Laporan</h3>
                        <a href="{{ route('reports.loans') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-file-pdf mr-2"></i>Laporan Peminjaman
                        </a>
                        <a href="{{ route('activity.logs') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('activity.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-history mr-2"></i>Log Aktivitas
                        </a>
                    </div>
                    @endif

                    @if(!auth()->user()->isAdmin())
                    <div class="pt-4">
                        <h3 class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Peminjaman</h3>
                        <a href="{{ route('loans.request') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('loans.request') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-plus-circle mr-2"></i>Ajukan Peminjaman
                        </a>
                        <a href="{{ route('loans.myloans') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('loans.myloans') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-list mr-2"></i>Riwayat Peminjaman
                        </a>
                    </div>

                    <div class="pt-4">
                        <h3 class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Pengembalian</h3>
                        <a href="{{ route('returns.return') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('returns.return') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-undo mr-2"></i>Kembalikan Alat
                        </a>
                    </div>
                    @endif

                    <div class="pt-4 border-t">
                        <a href="{{ route('equipment.list') }}" class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-eye mr-2"></i>Daftar Alat Tersedia
                        </a>
                    </div>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <div class="container mx-auto px-4 py-8">
                @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="text-red-600 font-bold mb-2">Ada Kesalahan!</h3>
                    <ul class="text-red-600 text-sm">
                        @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
        }
    </script>
    @yield('extra-js')
    @else
    @yield('content')
    @endif
</body>
</html>
