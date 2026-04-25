@extends('layouts.app')

@section('title', 'Edit Tarif Denda')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-7 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-5">Edit Tarif Denda</h2>

    {{-- Info Denda --}}
    <div class="bg-yellow-50 rounded-lg p-4 mb-6 border border-yellow-200">
        <p class="text-xs font-bold text-yellow-700 uppercase tracking-wide mb-1">⚠️ Info</p>
        <p class="text-xs text-yellow-600">
            Tarif ini digunakan sebagai acuan perhitungan denda pada sistem.
            Pastikan nominal sesuai dengan kebijakan yang berlaku.
        </p>
    </div>

    <form action="/admin/denda/{{ $denda->id }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama Tarif --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Tarif</label>
            <input type="text" name="nama" value="{{ old('nama', $denda->nama) }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm 
                          focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
            @error('nama') 
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
            @enderror
        </div>

        {{-- Berlaku Mulai --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Berlaku Mulai</label>
            <input type="date" name="berlaku_mulai"
                   value="{{ old('berlaku_mulai', $denda->berlaku_mulai) }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm 
                          focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
        </div>

        {{-- Nominal --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nominal Denda</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-500 font-semibold">Rp</span>
                <input type="number" name="nominal"
                       value="{{ old('nominal', $denda->nominal) }}"
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm 
                              focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
            </div>
            @error('nominal') 
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-6">
            <label class="flex items-center gap-3">
                <input type="checkbox" name="is_aktif" value="1"
                       {{ old('is_aktif', $denda->is_aktif) ? 'checked' : '' }}
                       class="w-5 h-5 text-sky-600 border-gray-300 rounded focus:ring-sky-500">
                <span class="text-sm text-slate-700 font-medium">Aktifkan tarif ini</span>
            </label>
        </div>

        {{-- Action --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Update
            </button>
            <a href="/admin/denda"
               class="bg-gray-100 hover:bg-gray-200 text-slate-700 text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection