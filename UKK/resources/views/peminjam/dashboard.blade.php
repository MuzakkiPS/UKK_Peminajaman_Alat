@extends('peminjam.layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Welcome --}}
<div class="bg-gradient-to-r from-sky-500 to-blue-600 rounded-2xl px-6 py-4 text-white mb-5">
    <h2 class="text-lg font-bold mb-0.5">Halo, {{ session('name') }}! 👋</h2>
    <p class="text-sky-100 text-sm">Selamat datang di sistem peminjaman alat.</p>
</div>

{{-- ALERT: Terlambat atau hampir jatuh tempo --}}
@php
    $today    = \Carbon\Carbon::today();
    $alerts   = collect();

    foreach ($peminjamanAktifList as $p) {
        $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali);
        $selisih    = $today->diffInDays($jatuhTempo, false); 

        if ($selisih < 0) {
            $alerts->push(['type' => 'terlambat', 'item' => $p, 'hari' => abs($selisih)]);
        } elseif ($selisih <= 2) {
            $alerts->push(['type' => 'hampir', 'item' => $p, 'hari' => $selisih]);
        }
    }
@endphp

@if($alerts->isNotEmpty())
    <div class="space-y-2 mb-5">
        @foreach($alerts as $alert)
            @if($alert['type'] == 'terlambat')
                <div class="flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm">
                    <span class="text-lg">🚨</span>
                    <div>
                        <p class="font-semibold text-red-700">Terlambat {{ $alert['hari'] }} hari!</p>
                        <p class="text-red-600 text-xs mt-0.5">
                            <strong>{{ $alert['item']->detail->alat->nama_alat ?? '-' }}</strong>
                            — batas kembali {{ $alert['item']->tanggal_kembali }}.
                            Segera kembalikan untuk menghindari denda lebih besar.
                        </p>
                    </div>
                </div>
            @else
                <div class="flex items-start gap-3 px-4 py-3 bg-amber-50 border border-amber-200 rounded-xl text-sm">
                    <span class="text-lg">⚠️</span>
                    <div>
                        <p class="font-semibold text-amber-700">
                            Jatuh tempo {{ $alert['hari'] == 0 ? 'hari ini' : 'dalam ' . $alert['hari'] . ' hari' }}
                        </p>
                        <p class="text-amber-600 text-xs mt-0.5">
                            <strong>{{ $alert['item']->detail->alat->nama_alat ?? '-' }}</strong>
                            — harus dikembalikan pada {{ $alert['item']->tanggal_kembali }}.
                        </p>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-sm text-center">
        <p class="text-xl font-bold text-slate-800">{{ $peminjamanSaya }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Total Peminjaman</p>
    </div>
    <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-sm text-center">
        <p class="text-xl font-bold text-sky-600">{{ $peminjamanAktif }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Sedang Dipinjam</p>
    </div>
    <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-sm text-center">
        <p class="text-xl font-bold text-slate-800">{{ $totalAlat }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Alat Tersedia</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-2 gap-3 mb-5">
    <a href="/peminjam/daftar-alat"
       class="flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-600 active:bg-sky-700 text-white font-semibold py-3 rounded-xl transition text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Pinjam Alat
    </a>
    <a href="/peminjam/kembalikan"
       class="flex items-center justify-center gap-2 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 font-semibold py-3 rounded-xl border border-gray-200 transition text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
        </svg>
        Kembalikan Alat
    </a>
</div>

{{-- Preview Peminjaman Aktif --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-700">Peminjaman Aktif</h3>
        <a href="/peminjam/kembalikan" class="text-xs text-sky-500 hover:underline">Lihat semua →</a>
    </div>

    @if($peminjamanAktifList->isEmpty())
        <div class="px-4 py-8 text-center">
            <p class="text-3xl mb-2">📭</p>
            <p class="text-sm text-slate-400">Tidak ada peminjaman aktif.</p>
            <a href="/peminjam/daftar-alat"
               class="inline-block mt-3 text-xs text-sky-500 font-semibold hover:underline">
                Pinjam alat sekarang →
            </a>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($peminjamanAktifList as $p)
            @php
                $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali);
                $selisih    = $today->diffInDays($jatuhTempo, false);
            @endphp
            <div class="px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $p->detail->alat->nama_alat ?? '-' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kembali: {{ $p->tanggal_kembali }}
                    </p>
                </div>
                @if($selisih < 0)
                    <span class="text-xs font-semibold bg-red-100 text-red-600 px-2.5 py-1 rounded-full">
                        Terlambat {{ abs($selisih) }}h
                    </span>
                @elseif($selisih <= 2)
                    <span class="text-xs font-semibold bg-amber-100 text-amber-600 px-2.5 py-1 rounded-full">
                        {{ $selisih == 0 ? 'Hari ini' : $selisih . ' hari lagi' }}
                    </span>
                @else
                    <span class="text-xs font-semibold bg-green-100 text-green-600 px-2.5 py-1 rounded-full">
                        {{ $selisih }} hari lagi
                    </span>
                @endif
            </div>
            @endforeach
        </div>
    @endif
</div>

@endsection