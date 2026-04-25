@extends('layouts.app')

@section('title', 'Edit Tanggal Peminjaman')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-7 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-5">Edit Tanggal Peminjaman</h2>

    @if(session('error'))
        <div class="mb-4 text-red-600 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form action="/{{ session('role') }}/peminjaman/{{ $peminjaman->id }}/update-tanggal" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam"
                   value="{{ $peminjaman->tanggal_pinjam }}"
                   class="w-full border px-3 py-2 rounded-lg">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold mb-1">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                   value="{{ $peminjaman->tanggal_kembali }}"
                   class="w-full border px-3 py-2 rounded-lg">
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-2 rounded-lg text-sm">
                Update
            </button>

            <a href="/{{ session('role') }}/peminjaman"
               class="bg-gray-100 hover:bg-gray-200 text-slate-700 px-5 py-2 rounded-lg text-sm">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection