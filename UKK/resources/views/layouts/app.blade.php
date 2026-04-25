<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PinjamAlat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-slate-800 text-white fixed top-0 left-0 min-h-screen flex flex-col">

            {{-- Logo --}}
            <div class="px-5 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-sky-400 font-bold text-base">PinjamAlat</h2>
                <p class="text-slate-400 text-xs mt-1">Sistem Peminjaman Alat</p>
            </div>

            {{-- User Info --}}
            <div class="px-5 py-4 bg-slate-800 border-b border-slate-700 flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-full bg-sky-400 text-slate-900 font-bold text-sm flex items-center justify-center flex-shrink-0">
                    {{ strtoupper(substr(session('name'), 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-200">{{ session('name') }}</p>
                    @if (session('role') == 'admin')
                        <span
                            class="text-xs bg-yellow-400 text-black px-2 py-0.5 rounded-full font-semibold uppercase">admin</span>
                    @elseif(session('role') == 'petugas')
                        <span
                            class="text-xs bg-emerald-400 text-black px-2 py-0.5 rounded-full font-semibold uppercase">petugas</span>
                    @elseif(session('role') == 'peminjam')
                        <span
                            class="text-xs bg-indigo-400 text-white px-2 py-0.5 rounded-full font-semibold uppercase">peminjam</span>
                    @endif
                </div>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 py-3">

                {{-- ADMIN --}}
                @if (session('role') == 'admin')
                    <p class="px-5 pt-3 pb-1 text-xs font-bold text-slate-500 uppercase tracking-widest">Master Data</p>
                    <a href="/admin/"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Dashboard</a>
                    <a href="/admin/user"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/user*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Kelola
                        User</a>
                    <a href="/admin/kategori"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/kategori*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Kelola
                        Kategori</a>
                    <a href="/admin/alat"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/alat*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Kelola
                        Alat</a>
                    <a href="/admin/denda"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4
{{ request()->is('admin/denda*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">
                        Kelola Denda
                    </a>
                    <p class="px-5 pt-4 pb-1 text-xs font-bold text-slate-500 uppercase tracking-widest">Transaksi</p>
                    <a href="/admin/peminjaman"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/peminjaman*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Data
                        Peminjaman</a>
                    <a href="/admin/pengembalian"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/pengembalian*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Data
                        Pengembalian</a>
                    <p class="px-5 pt-4 pb-1 text-xs font-bold text-slate-500 uppercase tracking-widest">Lainnya</p>
                    <a href="/admin/log"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('admin/log*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Log
                        Aktivitas</a>
                @endif

                {{-- PETUGAS --}}
                @if (session('role') == 'petugas')
                    <p class="px-5 pt-3 pb-1 text-xs font-bold text-slate-500 uppercase tracking-widest">Tugas</p>
                    <a href="/petugas/"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('petugas') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Dashboard</a>
                    <a href="/petugas/peminjaman"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('petugas/peminjaman*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Peminjaman</a>
                    <a href="/petugas/pengembalian"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('petugas/pengembalian*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Pengembalian</a>
                    <a href="/petugas/denda"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4
{{ request()->is('petugas/denda*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">
                        Data Denda
                    </a>
                    <p class="px-5 pt-4 pb-1 text-xs font-bold text-slate-500 uppercase tracking-widest">Laporan</p>
                    <a href="/petugas/laporan"
                        class="flex items-center gap-2 px-5 py-2.5 text-sm transition border-l-4 {{ request()->is('petugas/laporan*') ? 'bg-slate-700 text-white border-sky-400' : 'text-slate-400 hover:bg-slate-700 hover:text-white border-transparent hover:border-sky-400' }}">Laporan</a>
                @endif

            </nav>

            {{-- Logout --}}
            <div class="px-5 py-4 border-t border-slate-700">
                <a href="/logout" class="flex items-center gap-2 text-red-400 hover:text-red-300 text-sm transition">
                    🚪 Logout
                </a>
            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <div class="ml-64 flex-1 flex flex-col">

            {{-- Topbar --}}
            <div
                class="bg-white border-b border-gray-200 px-7 py-4 flex items-center justify-between sticky top-0 z-10 shadow-sm">
                <h1 class="text-lg font-bold text-slate-800">@yield('title', 'Dashboard')</h1>
                <span class="text-sm text-slate-400">{{ date('l, d F Y') }}</span>
            </div>

            {{-- Page Content --}}
            <div class="p-7 flex-1">

                @if (session('success'))
                    <div class="mb-5 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 px-4 py-3 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </div>

        </div>

    </div>

</body>

</html>
