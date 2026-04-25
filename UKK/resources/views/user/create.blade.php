@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')


<div class="bg-white mx-auto rounded-xl shadow-sm border border-gray-100 p-7 max-w-lg">
    <div class="mb-5 flex items-center gap-3">
        <h2 class="text-lg font-bold text-slate-800">Tambah User</h2>
    </div>

    <form action="/admin/user" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama</label>
            <input type="text" name="name" placeholder="Masukkan nama lengkap"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" name="email" placeholder="contoh@email.com"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
            <input type="password" name="password" placeholder="••••••••"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Role</label>
            <select name="role"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition bg-white">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="peminjam">Peminjam</option>
            </select>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Simpan
            </button>
            <a href="/admin/user"
               class="bg-gray-100 hover:bg-gray-200 text-slate-700 text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection