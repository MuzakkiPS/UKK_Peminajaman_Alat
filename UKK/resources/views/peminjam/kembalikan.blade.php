@extends('peminjam.layouts.app')

@section('title', 'Kembalikan Alat')

@section('content')

    <h2 class="text-lg font-bold text-slate-800 mb-5">Kembalikan Alat</h2>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div
            class="mb-4 flex items-start gap-3 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($peminjaman->isEmpty())

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-10 text-center">
            <p class="text-4xl mb-3">📭</p>
            <p class="text-slate-500 text-sm">Tidak ada alat yang sedang dipinjam.</p>
            <a href="/peminjam/daftar-alat"
                class="inline-block mt-4 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                Pinjam Alat
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            @foreach ($peminjaman as $p)
                <div
                    class="bg-white border rounded-xl p-5 shadow-sm
            {{ $p->status === 'menunggu' ? 'border-blue-200 bg-blue-50/30' : '' }}
            {{ $p->status === 'menunggu_konfirmasi' ? 'border-orange-200 bg-orange-50/30' : '' }}
            {{ $p->status === 'disetujui' ? 'border-green-200' : '' }}">

                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">
                                {{ $p->detail->alat->nama_alat ?? 'Alat' }}
                            </p>

                            <p class="text-xs text-slate-600 mt-0.5">
                                Jumlah: <span class="font-semibold">{{ $p->detail->jumlah ?? 0 }} unit</span>
                            </p>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Dipinjam: {{ $p->tanggal_pinjam }}
                            </p>
                        </div>

                        {{-- BADGE STATUS --}}
                        @if ($p->status === 'menunggu')
                            <span
                                class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                📥 Menunggu Persetujuan
                            </span>
                        @elseif($p->status === 'menunggu_konfirmasi')
                            <span
                                class="bg-orange-100 text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                🔄 Menunggu Konfirmasi Pengembalian
                            </span>
                        @elseif($p->status === 'disetujui')
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                ✅ Sedang Dipinjam
                            </span>
                        @endif
                    </div>

                    <div class="text-xs text-slate-500 mb-4">
                        Batas kembali:
                        <span class="font-semibold text-slate-700">{{ $p->tanggal_kembali }}</span>
                    </div>

                    {{-- DENDA --}}
                    @if ($p->status === 'menunggu_konfirmasi' && $p->pengembalian && $p->pengembalian->denda > 0)
                        <div class="mb-3 px-3 py-2 bg-red-50 border border-red-100 rounded-lg text-xs text-red-600">
                            ⚠️ Terlambat — Denda:
                            <span class="font-bold">Rp{{ number_format($p->pengembalian->denda, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    {{-- TOMBOL --}}
                    @if ($p->status === 'disetujui')
                        <a href="/peminjam/kembalikan/form?id={{ $p->id }}"
                            class="block w-full text-center bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                            Kembalikan Sekarang
                        </a>
                    @elseif($p->status === 'menunggu')
                        <div
                            class="w-full text-center bg-blue-100 text-blue-700 text-xs font-semibold px-4 py-2 rounded-lg cursor-not-allowed select-none">
                            📥 Menunggu Persetujuan Petugas
                        </div>
                    @elseif($p->status === 'menunggu_konfirmasi')
                        <div
                            class="w-full text-center bg-orange-100 text-orange-700 text-xs font-semibold px-4 py-2 rounded-lg cursor-not-allowed select-none">
                            🔄 Menunggu Konfirmasi Pengembalian
                        </div>
                    @endif

                </div>
            @endforeach

        </div>

    @endif

@endsection
