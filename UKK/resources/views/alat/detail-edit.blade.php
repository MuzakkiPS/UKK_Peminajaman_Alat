@extends('layouts.app')

@section('title', 'Edit Kondisi Unit')

@section('content')

{{-- ── Breadcrumb ── --}}
<div class="mb-4 flex items-center gap-2 text-sm text-slate-500">
    <a href="/admin/alat" class="hover:text-sky-600 transition">Data Alat</a>
    <span>/</span>
    <a href="/admin/alat/{{ $unit->alat_id }}/detail" class="hover:text-sky-600 transition">
        {{ $unit->alat->nama_alat }}
    </a>
    <span>/</span>
    <span class="text-slate-800 font-medium">Edit Kondisi</span>
</div>

<div class="max-w-lg">
    <h2 class="text-lg font-bold text-slate-800 mb-5">
        Edit Kondisi Unit — <span class="font-mono text-sky-600">{{ $unit->kode_unit }}</span>
    </h2>

    {{-- Info unit --}}
    @php
        $rusakTypes  = ['rusak_ringan', 'rusak_sedang', 'rusak_berat'];
        $isRusak     = in_array($unit->kondisi, $rusakTypes);
        $labelKondisi = $isRusak ? 'Rusak' : ucfirst($unit->kondisi);
    @endphp

    <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-6 text-sm text-slate-600">
        <p><span class="font-medium">Alat:</span> {{ $unit->alat->nama_alat }}</p>
        <p class="mt-1"><span class="font-medium">Kondisi saat ini:</span>
            <span class="font-semibold
                @if($unit->kondisi === 'baik') text-emerald-600
                @elseif($isRusak) text-amber-600
                @else text-red-600 @endif">
                {{ $labelKondisi }}
            </span>
        </p>
    </div>

    {{-- ── Peringatan jika kondisi rusak/hilang ── --}}
    @if($unit->kondisi !== 'baik')
    <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-5 text-sm text-amber-800">
        <p class="font-semibold mb-1">⚠️ Unit bermasalah</p>
        <p>Unit ini sedang dalam kondisi <strong>{{ $labelKondisi }}</strong> dan tidak dihitung sebagai stok tersedia.
           Ubah kondisi menjadi <strong>Baik</strong> jika peminjam sudah melakukan ganti rugi (cash / barang baru).</p>
    </div>
    @endif

    {{-- ── Form ── --}}
    <form action="/admin/alat/unit/{{ $unit->id }}" method="POST"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-5">
        @csrf
        @method('PUT')

        {{-- Kondisi ── --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Kondisi Baru</label>
            <div class="grid grid-cols-2 gap-3">

                {{-- Baik --}}
                <label class="cursor-pointer">
                    <input type="radio" name="kondisi" value="baik" class="peer sr-only"
                           {{ old('kondisi', $unit->kondisi) === 'baik' ? 'checked' : '' }}>
                    <div class="border-2 rounded-xl p-3 text-center text-sm font-semibold transition
                                peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700
                                border-gray-200 text-slate-500 hover:border-emerald-300">
                        Baik
                    </div>
                </label>

                {{-- Rusak Ringan --}}
                <label class="cursor-pointer">
                    <input type="radio" name="kondisi" value="rusak_ringan" class="peer sr-only"
                           {{ old('kondisi', $unit->kondisi) === 'rusak_ringan' ? 'checked' : '' }}>
                    <div class="border-2 rounded-xl p-3 text-center text-sm font-semibold transition
                                peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:text-yellow-700
                                border-gray-200 text-slate-500 hover:border-yellow-300">
                        Rusak Ringan
                    </div>
                </label>

                {{-- Rusak Sedang --}}
                <label class="cursor-pointer">
                    <input type="radio" name="kondisi" value="rusak_sedang" class="peer sr-only"
                           {{ old('kondisi', $unit->kondisi) === 'rusak_sedang' ? 'checked' : '' }}>
                    <div class="border-2 rounded-xl p-3 text-center text-sm font-semibold transition
                                peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700
                                border-gray-200 text-slate-500 hover:border-amber-300">
                        Rusak Sedang
                    </div>
                </label>

                {{-- Rusak Berat --}}
                <label class="cursor-pointer">
                    <input type="radio" name="kondisi" value="rusak_berat" class="peer sr-only"
                           {{ old('kondisi', $unit->kondisi) === 'rusak_berat' ? 'checked' : '' }}>
                    <div class="border-2 rounded-xl p-3 text-center text-sm font-semibold transition
                                peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700
                                border-gray-200 text-slate-500 hover:border-orange-300">
                        Rusak Berat
                    </div>
                </label>

                {{-- Hilang --}}
                <label class="cursor-pointer col-span-2">
                    <input type="radio" name="kondisi" value="hilang" class="peer sr-only"
                           {{ old('kondisi', $unit->kondisi) === 'hilang' ? 'checked' : '' }}>
                    <div class="border-2 rounded-xl p-3 text-center text-sm font-semibold transition
                                peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700
                                border-gray-200 text-slate-500 hover:border-red-300">
                        Hilang
                    </div>
                </label>

            </div>
            @error('kondisi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3 pt-1">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                Simpan Perubahan
            </button>
            <a href="/admin/alat/{{ $unit->alat_id }}/detail"
               class="text-sm text-slate-500 hover:text-slate-800 transition">Batal</a>
        </div>
    </form>
</div>

@endsection