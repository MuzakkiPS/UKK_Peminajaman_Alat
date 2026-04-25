@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-7 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-5">Edit Alat</h2>

    <form action="/admin/alat/{{ $alat->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
            <select name="kategori_id"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ $alat->kategori_id == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok</label>
            <input type="number" name="stok" value="{{ $alat->stok }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga</label>
            <input type="number" name="harga" value="{{ $alat->harga }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Lama</label><br>
            @if($alat->foto)
                <img src="{{ asset('storage/' . $alat->foto) }}" width="100" class="rounded-lg mb-2">
            @else
                <span class="text-xs text-gray-400">Tidak ada foto</span>
            @endif
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Foto</label>
            <input type="file" name="foto" class="w-full text-sm">
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg">
                Update
            </button>
            <a href="/admin/alat"
               class="bg-gray-100 hover:bg-gray-200 text-slate-700 text-sm font-semibold px-6 py-2.5 rounded-lg">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection