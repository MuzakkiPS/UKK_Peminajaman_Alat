@extends('peminjam.layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')

    {{-- Tombol Back --}}
    <a href="/peminjam/daftar-alat"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 font-medium mb-5 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Alat
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-lg mx-auto">

        <h2 class="text-lg font-bold text-slate-800 mb-5">Ajukan Peminjaman</h2>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div
                class="mb-4 flex items-start gap-3 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if (session('error'))
            <div
                class="mb-4 flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Validasi Laravel --}}
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $selectedAlat = $alats->firstWhere('id', request('alat_id'));
        @endphp

        <form action="/peminjam/pinjam" method="POST">
            @csrf

            <input type="hidden" name="user_id" value="{{ session('id') }}">

            {{-- ALAT --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alat</label>

                <input type="hidden" name="alat_id" value="{{ $selectedAlat->id ?? '' }}">

                <div class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 text-slate-600">
                    @if ($selectedAlat)
                        {{ $selectedAlat->nama_alat }} (Stok: {{ $selectedAlat->stok }})
                    @else
                        <span class="text-red-500">Alat tidak ditemukan</span>
                    @endif
                </div>
            </div>

            {{-- JUMLAH --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah</label>

                <input type="number" value="{{ old('jumlah', 1) }}" readonly
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-100 text-slate-500 cursor-not-allowed">

                <input type="hidden" name="jumlah" value="1">
            </div>

            {{-- Tanggal Pinjam --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                    value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition">
            </div>

            {{-- Tanggal Kembali --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                    min="{{ date('Y-m-d') }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition @error('tanggal_kembali') border-red-400 @enderror">

                @error('tanggal_kembali')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- WARNING: Durasi lebih dari 7 hari --}}
            <div id="warning-durasi"
                class="hidden mb-4 flex items-start gap-3 px-4 py-3 bg-amber-50 border border-amber-300 text-amber-800 rounded-lg text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0 mt-0.5 text-amber-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <div>
                    <p class="font-semibold">Durasi peminjaman lebih dari 7 hari</p>
                    <p class="text-amber-700 mt-0.5">
                        Peminjaman yang melebihi 7 hari memerlukan keterangan alasan. Mohon isi kolom keterangan di bawah
                        ini.
                    </p>
                </div>
            </div>

            {{-- KETERANGAN (muncul jika > 7 hari) --}}
            <div id="kolom-keterangan" class="{{ old('keterangan') || $errors->has('keterangan') ? '' : 'hidden' }} mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Keterangan
                    <span class="text-red-500">*</span>
                    <span class="text-slate-400 font-normal">(wajib diisi jika lebih dari 7 hari)</span>
                </label>
                <textarea name="keterangan" id="keterangan" rows="3"
                    placeholder="Jelaskan alasan Anda memerlukan peminjaman lebih dari 7 hari..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent transition resize-none @error('keterangan') border-red-400 @enderror">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Spacer jika keterangan hidden --}}
            <div id="spacer-keterangan" class="{{ old('keterangan') || $errors->has('keterangan') ? 'hidden' : '' }} mb-6">
            </div>

            <button type="submit"
                class="w-full bg-sky-500 hover:bg-sky-600 active:bg-sky-700 text-white font-semibold py-2.5 rounded-lg transition text-sm">
                Ajukan Peminjaman
            </button>

        </form>

    </div>

    <script>
        const inputPinjam = document.getElementById('tanggal_pinjam');
        const inputKembali = document.getElementById('tanggal_kembali');
        const warningEl = document.getElementById('warning-durasi');
        const keteranganDiv = document.getElementById('kolom-keterangan');
        const spacerDiv = document.getElementById('spacer-keterangan');
        const keteranganEl = document.getElementById('keterangan');

        function hitungDurasi() {
            const pinjam = inputPinjam.value;
            const kembali = inputKembali.value;

            if (!pinjam || !kembali) return;

            const tPinjam = new Date(pinjam);
            const tKembali = new Date(kembali);
            const selisih = (tKembali - tPinjam) / (1000 * 60 * 60 * 24); // hari

            if (selisih > 7) {
                warningEl.classList.remove('hidden');
                keteranganDiv.classList.remove('hidden');
                spacerDiv.classList.add('hidden');
                keteranganEl.required = true;
            } else {
                warningEl.classList.add('hidden');
                keteranganDiv.classList.add('hidden');
                spacerDiv.classList.remove('hidden');
                keteranganEl.required = false;
            }
        }

        inputPinjam.addEventListener('change', hitungDurasi);
        inputKembali.addEventListener('change', hitungDurasi);

        document.addEventListener('DOMContentLoaded', hitungDurasi);
    </script>

@endsection
