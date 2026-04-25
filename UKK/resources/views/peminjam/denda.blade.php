@extends('peminjam.layouts.app')

@section('title', 'Denda Saya')

@section('content')

    <div class="mb-5">
        <h2 class="text-lg font-bold text-slate-800">Denda Saya</h2>
        <p class="text-sm text-slate-500 mt-0.5">Riwayat denda dari peminjaman yang pernah kamu lakukan.</p>
    </div>

    {{-- ── Alert denda belum lunas ── --}}
    @if ($adaDendaBelumLunas)
        <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3.5 flex items-start gap-3">
            <span class="text-red-500 text-lg mt-0.5">⚠️</span>
            <div>
                <p class="text-sm font-semibold text-red-700">Kamu memiliki denda yang belum dilunasi</p>
                <p class="text-xs text-red-500 mt-0.5">
                    Kamu tidak dapat mengajukan peminjaman baru sampai semua denda dilunasi.
                    Hubungi petugas untuk melakukan pelunasan.
                </p>
            </div>
        </div>
    @endif

    {{-- ── Flash message ── --}}
    @if (session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-2.5 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Tabel denda ── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alat</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Kembali</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Dikembalikan</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kondisi</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Total Denda</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dendas as $key => $d)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-slate-600">{{ $key + 1 }}</td>

                        <td class="px-5 py-3 font-medium text-slate-800">
                            {{ $d->peminjaman->detail->alat->nama_alat ?? '-' }}
                            <span class="text-xs text-slate-400 block">
                                {{ $d->peminjaman->detail->jumlah ?? '-' }} unit
                            </span>
                        </td>

                        <td class="px-5 py-3 text-slate-600">
                            {{ \Carbon\Carbon::parse($d->peminjaman->tanggal_kembali)->format('d M Y') }}
                        </td>

                        <td class="px-5 py-3 text-slate-600">
                            {{ \Carbon\Carbon::parse($d->tanggal_dikembalikan)->format('d M Y') }}
                        </td>

                        <td class="px-5 py-3">
                            @if ($d->kondisi === 'baik')
                                <span
                                    class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">Baik</span>
                            @elseif($d->kondisi === 'rusak_ringan')
                                <span
                                    class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak
                                    Ringan</span>
                            @elseif($d->kondisi === 'rusak_sedang')
                                <span
                                    class="bg-orange-100 text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak
                                    Sedang</span>
                            @elseif($d->kondisi === 'rusak_berat')
                                <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak
                                    Berat</span>
                            @elseif($d->kondisi === 'hilang')
                                <span
                                    class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">Hilang</span>
                            @else
                                <span class="text-slate-400 text-xs">—</span>
                            @endif
                        </td>

                        <td class="px-5 py-3 font-bold text-red-600">
                            Rp {{ number_format($d->denda) }}
                        </td>

                        <td class="px-5 py-3">
                            @if ($d->status_bayar === 'sudah')
                                <span
                                    class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    ✅ Lunas
                                    @if ($d->metode_pengembalian)
                                        <span class="font-normal">({{ $d->metode_pengembalian }})</span>
                                    @endif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    ⏳ Belum Lunas
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-400 text-sm">
                            Kamu belum memiliki riwayat denda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
