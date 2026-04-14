<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan') — SiPustaka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="w-64 bg-slate-900 text-white flex flex-col shadow-xl">

        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-slate-800">
            <h1 class="text-xl font-bold tracking-tight flex items-center gap-2">
                📚 <span>SiPustaka</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Sistem Informasi Perpustakaan</p>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

            @auth
                @if(auth()->user()->isAdmin())
                    <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-widest">Admin</p>

                    {{-- Menu Item --}}
                    <x-nav-link :href="route('admin.buku.index')" :active="request()->routeIs('admin.buku.*')">
                        📖 Manajemen Buku
                    </x-nav-link>

                    <x-nav-link :href="route('admin.transaksi.index')" :active="request()->routeIs('admin.transaksi.*')">
                        📋 Semua Transaksi
                    </x-nav-link>

                    <x-nav-link :href="route('admin.anggota.index')" :active="request()->routeIs('admin.anggota.*')">
                        👥 Kelola Anggota
                    </x-nav-link>

                @elseif(auth()->user()->isPeminjam())
                    <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-widest">Menu</p>

                    <x-nav-link :href="route('peminjam.dashboard')" :active="request()->routeIs('peminjam.dashboard')">
                        🏠 Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('peminjam.buku.index')" :active="request()->routeIs('peminjam.buku.index')">
                        📚 Koleksi Buku
                    </x-nav-link>

                    <x-nav-link :href="route('peminjam.transaksi.create')" :active="request()->routeIs('peminjam.transaksi.create')">
                        ➕ Pinjam Buku
                    </x-nav-link>

                    <x-nav-link :href="route('peminjam.transaksi.riwayat')" :active="request()->routeIs('peminjam.transaksi.riwayat')">
                        🕒 Riwayat Peminjaman
                    </x-nav-link>
                @endif
            @endauth

        </nav>

        {{-- User --}}
        @auth
        <div class="px-4 py-4 border-t border-slate-800 bg-slate-950">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="w-full text-left text-xs text-slate-400 hover:text-red-400 transition">
                    🚪 Keluar
                </button>
            </form>
        </div>
        @endauth

    </aside>

    {{-- ===================== MAIN ===================== --}}
    <div class="flex-1 flex flex-col">

        {{-- Topbar --}}
        <header class="bg-white border-b px-6 py-4 flex justify-between items-center shadow-sm">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">
                    @yield('page-title', 'Dashboard')
                </h2>
                <p class="text-xs text-slate-400">
                    @yield('page-subtitle')
                </p>
            </div>

            <div class="text-sm text-slate-500">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </header>

        {{-- Flash Message --}}
        <div class="px-6 pt-4 space-y-2">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm shadow-sm">
                    ✔ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 px-4 py-2 rounded-lg text-sm shadow-sm">
                    ✖ {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto px-6 py-5">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>