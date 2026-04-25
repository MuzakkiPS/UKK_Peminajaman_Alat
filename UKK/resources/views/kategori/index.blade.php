@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">Data Kategori</h2>
    <a href="/admin/kategori/create"
       class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">

        <thead class="bg-slate-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">No</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Nama Kategori</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
        @foreach($kategoris as $key => $kategori)
            <tr class="hover:bg-gray-50 transition">

                <td class="px-5 py-3 text-slate-600">{{ $key+1 }}</td>
                <td class="px-5 py-3 font-medium text-slate-800">{{ $kategori->nama_kategori }}</td>

                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <a href="/admin/kategori/{{ $kategori->id }}/edit"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            Edit
                        </a>
                        <form action="/admin/kategori/{{ $kategori->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                    onclick="return confirm('Yakin hapus data ini?')">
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