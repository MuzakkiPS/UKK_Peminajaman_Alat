@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- WELCOME CARD --}}
<div class="bg-gradient-to-r from-slate-800 to-blue-700 rounded-2xl px-6 py-5 text-white mb-6">
    <h2 class="text-2xl font-bold mb-1">Selamat Datang, {{ session('name') }}!</h2>
    <p class="text-blue-100">
        @if(session('role') == 'admin')
            Anda login sebagai Administrator. Kelola semua data aplikasi dari sini.
        @elseif(session('role') == 'petugas')
            Anda login sebagai Petugas. Pantau dan kelola peminjaman alat.
        @endif
    </p>
</div>

{{-- ============================= --}}
{{-- ADMIN DASHBOARD               --}}
{{-- ============================= --}}
@if(session('role') == 'admin')

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">👥</div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalUser }}</p>
            <p class="text-sm text-slate-500">Total User</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl">🔧</div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalAlat }}</p>
            <p class="text-sm text-slate-500">Total Alat</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-yellow-50 flex items-center justify-center text-xl">📋</div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPeminjaman }}</p>
            <p class="text-sm text-slate-500">Total Peminjaman</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-xl">⏳</div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $peminjamanMenunggu }}</p>
            <p class="text-sm text-slate-500">Menunggu</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-xl">↩️</div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPengembalian }}</p>
            <p class="text-sm text-slate-500">Pengembalian</p>
        </div>
    </div>
</div>

{{-- CHARTS SECTION --}}
<div class="grid grid-cols-1 gap-6">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Peminjaman per Bulan</h3>
        <div class="h-72">
            <canvas id="chartBulan"></canvas>
        </div>
    </div>

</div>

{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chartBulan'), {
        type: 'bar',
        data: {
            labels: @json($labelBulan),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($peminjamanPerBulan),
                backgroundColor: 'rgba(14, 165, 233, 0.85)',
                borderColor: '#0ea5e9',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
            }
        }
    });
</script>

@endif


{{-- ============================= --}}
{{-- PETUGAS DASHBOARD             --}}
{{-- ============================= --}}
@if(session('role') == 'petugas')

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-6 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center text-3xl">⏳</div>
        <div>
            <p class="text-3xl font-bold text-slate-800">{{ $peminjamanMenunggu ?? 0 }}</p>
            <p class="text-sm text-slate-500">Menunggu</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-3xl">✅</div>
        <div>
            <p class="text-3xl font-bold text-slate-800">{{ $peminjamanDisetujui ?? 0 }}</p>
            <p class="text-sm text-slate-500">Disetujui</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-3xl">❌</div>
        <div>
            <p class="text-3xl font-bold text-slate-800">{{ $peminjamanDitolak ?? 0 }}</p>
            <p class="text-sm text-slate-500">Ditolak</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 flex items-center gap-4 shadow-sm border border-gray-100">
        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-3xl">↩️</div>
        <div>
            <p class="text-3xl font-bold text-slate-800">{{ $totalPengembalian ?? 0 }}</p>
            <p class="text-sm text-slate-500">Dikembalikan</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Peminjaman Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <h3 class="text-base font-semibold text-slate-700">Peminjaman Terbaru</h3>
            <a href="/petugas/peminjaman" class="text-xs text-sky-600 hover:text-sky-700 font-medium flex items-center gap-1">
                Lihat semua →
            </a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($peminjamanTerbaru as $p)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $p->user->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $p->detail->alat->nama_alat ?? '-' }} • {{ $p->tanggal_pinjam ?? '-' }}
                    </p>
                </div>
                @if($p->status == 'menunggu')
                    <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">Menunggu</span>
                @elseif($p->status == 'disetujui')
                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">Disetujui</span>
                @elseif($p->status == 'ditolak')
                    <span class="bg-red-100 text-red-700 text-xs font-semibold px-3 py-1 rounded-full">Ditolak</span>
                @elseif($p->status == 'menunggu_konfirmasi')
                    <span class="bg-orange-100 text-orange-700 text-xs font-semibold px-3 py-1 rounded-full">Konfirmasi</span>
                @elseif($p->status == 'dikembalikan')
                    <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full">Dikembalikan</span>
                @endif
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-400 text-sm">Belum ada data peminjaman terbaru.</div>
            @endforelse
        </div>
    </div>

    {{-- Menunggu Konfirmasi Pengembalian --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <h3 class="text-base font-semibold text-slate-700">Menunggu Konfirmasi Pengembalian</h3>
            <a href="/petugas/pengembalian" class="text-xs text-sky-600 hover:text-sky-700 font-medium flex items-center gap-1">
                Lihat semua →
            </a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($menungguKonfirmasi as $p)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $p->user->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $p->detail->alat->nama_alat ?? '-' }} • Kembali: {{ $p->tanggal_kembali ?? '-' }}
                    </p>
                </div>
                <a href="/petugas/pengembalian/{{ $p->pengembalian->id ?? '' }}/konfirmasi"
                   class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                    Konfirmasi
                </a>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-400 text-sm">Tidak ada pengembalian yang perlu dikonfirmasi saat ini.</div>
            @endforelse
        </div>
    </div>

</div>

@endif

@endsection