<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PinjamAlat') - PinjamAlat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="/peminjam/" class="flex items-center gap-2">
                    <span class="font-bold text-slate-800 text-base">PinjamAlat</span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="/peminjam/"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->is('peminjam') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="/peminjam/daftar-alat"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->is('peminjam/daftar-alat*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                        Daftar Alat
                    </a>

                    <a href="/peminjam/kembalikan"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->is('peminjam/kembalikan*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                        Peminjaman & Pengembalian
                    </a>
                    <a href="/peminjam/denda"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->is('peminjam/denda*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                        Denda
                    </a>
                </div>

                {{-- Desktop User & Logout --}}
                <div class="hidden md:flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-full bg-sky-500 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(session('name'), 0, 1)) }}
                        </div>
                        <span class="text-sm font-medium text-slate-700">{{ session('name') }}</span>
                    </div>
                    <a href="/logout" class="text-sm text-red-500 hover:text-red-600 font-medium transition">
                        Logout
                    </a>
                </div>

                {{-- Mobile Hamburger --}}
                <button onclick="toggleMenu()"
                    class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-gray-100 transition">
                    <svg id="icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-1">

                {{-- User Info Mobile --}}
                <div class="flex items-center gap-3 px-3 py-3 mb-2 bg-gray-50 rounded-lg">
                    <div
                        class="w-9 h-9 rounded-full bg-sky-500 text-white font-bold text-sm flex items-center justify-center">
                        {{ strtoupper(substr(session('name'), 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ session('name') }}</p>
                        <span
                            class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-semibold">peminjam</span>
                    </div>
                </div>

                <a href="/peminjam/"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                {{ request()->is('peminjam') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                    Dashboard
                </a>
                <a href="/peminjam/daftar-alat"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                {{ request()->is('peminjam/daftar-alat*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                    Daftar Alat
                </a>

                <a href="/peminjam/kembalikan"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                {{ request()->is('peminjam/kembalikan*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                    Peminjaman & Pengembalian
                </a>

                <a href="/peminjam/denda"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                {{ request()->is('peminjam/denda*') ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-gray-100' }}">
                    Denda
                </a>

                <div class="pt-2 border-t border-gray-100">
                    <a href="/logout"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition">
                        Logout
                    </a>
                </div>

            </div>
        </div>
    </nav>

    {{-- PAGE CONTENT --}}
    <div class="max-w-5xl mx-auto px-4 py-6">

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

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClose = document.getElementById('icon-close');

            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        }
    </script>

</body>

</html>
