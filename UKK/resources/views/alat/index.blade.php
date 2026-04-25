@extends('layouts.app')

@section('title', 'Data Alat')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">Data Alat</h2>
    <a href="/admin/alat/create"
       class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        + Tambah Alat
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">

        <thead class="bg-slate-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">No</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama Alat</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kategori</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Stok</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Harga</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Foto</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
        @foreach($alats as $key => $alat)
            <tr class="hover:bg-gray-50 transition">

                <td class="px-5 py-3 text-slate-600">{{ $key+1 }}</td>
                <td class="px-5 py-3 font-medium text-slate-800">{{ $alat->nama_alat }}</td>
                <td class="px-5 py-3 text-slate-600">{{ $alat->kategori->nama_kategori }}</td>

                <td class="px-5 py-3">
                    <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                        {{ $alat->stok }} unit
                    </span>
                </td>

                <td class="px-5 py-3 text-slate-700 font-semibold">
                    Rp {{ number_format($alat->harga, 0, ',', '.') }}
                </td>

                <td class="px-5 py-3">
                    @if($alat->foto)
                        <img src="{{ asset('storage/' . $alat->foto) }}" width="60" class="rounded-lg">
                    @else
                        <span class="text-xs text-gray-400">Tidak ada</span>
                    @endif
                </td>

                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                                <a href="/admin/alat/{{ $alat->id }}/detail"
           class="bg-slate-600 hover:bg-slate-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
            Detail Unit
        </a>
                        <a href="/admin/alat/{{ $alat->id }}/edit"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            Edit
                        </a>
                        <form action="/admin/alat/{{ $alat->id }}" method="POST">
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