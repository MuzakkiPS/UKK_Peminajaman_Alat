<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PinjamAlat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center">

<div class="w-full max-w-md px-6">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-white">PinjamAlat</h1>
        <p class="text-slate-400 text-sm mt-1">Sistem Peminjaman Alat</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-2xl p-8">

        <h2 class="text-lg font-bold text-slate-800 mb-1">Selamat Datang!</h2>
        <p class="text-slate-500 text-sm mb-6">Silakan login untuk melanjutkan</p>

        {{-- Error --}}
        @if(session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            ❌ {{ session('error') }}
        </div>
        @endif

        <form action="/login-proses" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" placeholder="contoh@email.com"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
            </div>

            <button type="submit"
                    class="w-full bg-sky-500 hover:bg-sky-600 text-white font-semibold py-2.5 rounded-lg transition text-sm">
                Login →
            </button>

        </form>

    </div>

    <p class="text-center text-slate-500 text-xs mt-6">© 2025 PinjamAlat. All rights reserved.</p>

</div>

</body>
</html>