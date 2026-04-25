@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-7 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-5">Edit Kategori</h2>

    <form action="/admin/kategori/{{ $kategori->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Update
            </button>
            <a href="/admin/kategori"
               class="bg-gray-100 hover:bg-gray-200 text-slate-700 text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection