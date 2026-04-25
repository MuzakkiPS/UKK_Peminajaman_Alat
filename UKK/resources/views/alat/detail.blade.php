@extends('layouts.app')

@section('title', 'Detail Unit: ' . $alat->nama_alat)

@section('content')

{{-- ── Breadcrumb ── --}}
<div class="mb-4 flex items-center gap-2 text-sm text-slate-500">
    <a href="/admin/alat" class="hover:text-sky-600 transition">Data Alat</a>
    <span>/</span>
    <span class="text-slate-800 font-medium">{{ $alat->nama_alat }}</span>
</div>

{{-- ── Header ── --}}
<div class="mb-5 flex items-start justify-between">
    <div>
        <h2 class="text-lg font-bold text-slate-800">Detail Unit — {{ $alat->nama_alat }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            Kategori: <span class="font-medium">{{ $alat->kategori->nama_kategori }}</span>
            &nbsp;·&nbsp;
            Harga: <span class="font-medium">Rp {{ number_format($alat->harga, 0, ',', '.') }}</span>
        </p>
    </div>
    <a href="/admin/alat" class="text-sm text-slate-500 hover:text-slate-800 transition">← Kembali</a>
</div>

{{-- ── Ringkasan kondisi ── --}}
@php
    $rusakTypes = ['rusak_ringan', 'rusak_sedang', 'rusak_berat'];
    $totalUnit  = $units->count();
    $unitBaik   = $units->where('kondisi', 'baik')->count();
    $unitRusak  = $units->whereIn('kondisi', $rusakTypes)->count();
    $unitHilang = $units->where('kondisi', 'hilang')->count();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    <div class="bg-white border border-gray-100 rounded-xl px-4 py-3 shadow-sm">
        <p class="text-xs text-slate-500 font-medium uppercase">Total Unit</p>
        <p class="text-2xl font-bold text-slate-800 mt-0.5">{{ $totalUnit }}</p>
    </div>
    <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3 shadow-sm">
        <p class="text-xs text-emerald-600 font-medium uppercase">Baik</p>
        <p class="text-2xl font-bold text-emerald-700 mt-0.5">{{ $unitBaik }}</p>
    </div>
    <div class="bg-amber-50 border border-amber-100 rounded-xl px-4 py-3 shadow-sm">
        <p class="text-xs text-amber-600 font-medium uppercase">Rusak</p>
        <p class="text-2xl font-bold text-amber-700 mt-0.5">{{ $unitRusak }}</p>
    </div>
    <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-3 shadow-sm">
        <p class="text-xs text-red-500 font-medium uppercase">Hilang</p>
        <p class="text-2xl font-bold text-red-600 mt-0.5">{{ $unitHilang }}</p>
    </div>
</div>

{{-- ── Flash message ── --}}
@if(session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-2.5 rounded-lg">
        {{ session('success') }}
    </div>
@endif

{{-- ── Tabel unit ── --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kode Unit</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kondisi</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status Pinjam</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Diupdate</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($units as $unit)
            <tr class="hover:bg-gray-50 transition">

                <td class="px-5 py-3 font-mono font-semibold text-slate-700 text-xs tracking-wider">
                    {{ $unit->kode_unit }}
                </td>

                <td class="px-5 py-3">
                    @if($unit->kondisi === 'baik')
                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span> Baik
                        </span>
                    @elseif(in_array($unit->kondisi, ['rusak_ringan', 'rusak_sedang', 'rusak_berat']))
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 inline-block"></span> Rusak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span> Hilang
                        </span>
                    @endif
                </td>

                {{-- Status Pinjam --}}
                <td class="px-5 py-3">
                    @if(isset($dipinjam[$unit->kode_unit]))
                        <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 inline-block"></span> Sedang Dipinjam
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span> Tersedia
                        </span>
                    @endif
                </td>

                <td class="px-5 py-3 text-slate-400 text-xs">
                    {{ $unit->updated_at->format('d/m/Y H:i') }}
                </td>

                <td class="px-5 py-3">
                    <a href="/admin/alat/unit/{{ $unit->id }}/edit"
                       class="bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                        Edit Kondisi
                    </a>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-400 text-sm">
                    Belum ada unit terdaftar.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection