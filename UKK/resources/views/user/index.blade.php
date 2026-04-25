@extends('layouts.app')

@section('title', 'Data User')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">Data User</h2>
    <a href="/admin/user/create"
       class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        + Tambah User
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">

        <thead class="bg-slate-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">No</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Nama</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Email</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Role</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
        @foreach($users as $key => $user)
            <tr class="hover:bg-gray-50 transition">

                <td class="px-5 py-3 text-slate-600">{{ $key+1 }}</td>

                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-sky-400 text-slate-900 font-bold text-xs flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="font-medium text-slate-800">{{ $user->name }}</span>
                    </div>
                </td>

                <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>

                <td class="px-5 py-3">
                    @if($user->role == 'admin')
                        <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Admin</span>
                    @elseif($user->role == 'petugas')
                        <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">Petugas</span>
                    @elseif($user->role == 'peminjam')
                        <span class="bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">Peminjam</span>
                    @endif
                </td>

                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <a href="/admin/user/{{ $user->id }}/edit"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            Edit
                        </a>
                        <form action="/admin/user/{{ $user->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                    onclick="return confirm('Yakin hapus user ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
        @endforeach
        </tbody>

    </table>
</div>

@endsection