@extends('peminjam.layouts.app')

@section('title', 'Form Pengembalian')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-5">Form Pengembalian Alat</h2>

    {{-- Info Peminjaman --}}
    <div class="bg-slate-50 rounded-lg p-4 mb-4 border border-slate-200">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Info Peminjaman</p>
        <div class="grid grid-cols-2 gap-2 text-sm">
            <div>
                <p class="text-slate-500 text-xs">Nama Alat</p>
                <p class="font-semibold text-slate-800">{{ $peminjaman->detail->alat->nama_alat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs">Tanggal Pinjam</p>
                <p class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs">Batas Kembali</p>
                <p class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs">Status</p>
                <span class="bg-sky-100 text-sky-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter">
                    {{ str_replace('_', ' ', $peminjaman->status) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Perhitungan Denda  --}}
    @php
        $tanggalKembali   = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
        $tanggalSekarang  = \Carbon\Carbon::now()->startOfDay();
        

        $terlambat = 0;
        if($tanggalSekarang->greaterThan($tanggalKembali)) {
            $terlambat = $tanggalSekarang->diffInDays($tanggalKembali);
        }
        
      
        $estimasiDenda = $terlambat * $dendaPerHari;
    @endphp

    {{-- Tampilan Info Tarif --}}
    <div class="mb-6">
        @if($terlambat > 0)
            <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-100 text-red-600 text-[10px]">⚠️</span>
                    <p class="text-xs font-bold text-red-700 uppercase tracking-wide">Peringatan Keterlambatan</p>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-red-500 text-xs">Keterlambatan</span>
                        <span class="font-bold text-red-700">{{ $terlambat }} Hari</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-red-500 text-xs">Tarif Denda Aktif</span>
                        <span class="font-bold text-red-700">Rp {{ number_format($dendaPerHari) }}/hari</span>
                    </div>
                    <div class="pt-2 border-t border-red-200 flex justify-between items-end">
                        <span class="text-red-500 text-xs">Total Estimasi Denda</span>
                        <span class="font-black text-red-700 text-lg">Rp {{ number_format($estimasiDenda) }}</span>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-emerald-50 rounded-lg p-4 border border-emerald-200">
                <div class="flex items-center gap-2 mb-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 text-[10px]">✓</span>
                    <p class="text-xs font-bold text-emerald-700 uppercase tracking-wide">Tepat Waktu</p>
                </div>
                <p class="text-[11px] text-emerald-600 leading-relaxed">
                    Anda mengembalikan alat sesuai jadwal. Tidak ada denda keterlambatan yang dikenakan.
                    <br>
                    <span class="text-[10px] opacity-75">*Tarif denda harian saat ini: Rp {{ number_format($dendaPerHari) }}</span>
                </p>
            </div>
        @endif
    </div>

    <form action="/peminjam/kembalikan" method="POST">
        @csrf
        <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

        <button type="submit"
                onclick="return confirm('Apakah Anda yakin ingin mengajukan pengembalian alat ini?')"
                class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-sky-200 transition-all active:scale-95 text-sm">
            Ajukan Pengembalian
        </button>
        
        <p class="text-center text-[10px] text-slate-400 mt-4">
            *Status alat akan dicek oleh petugas setelah pengajuan ini dikirim.
        </p>
    </form>

</div>

@endsection