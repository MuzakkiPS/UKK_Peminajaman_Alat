@extends('layouts.app')

@section('title', session('role') == 'admin' ? 'Data Pengembalian' : 'Monitor Pengembalian')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">
        @if(session('role') == 'admin') Data Pengembalian @else Monitor Pengembalian @endif
    </h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">User</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alat</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tgl Pinjam</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tgl Kembali</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kondisi</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Denda</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
            @foreach($peminjaman as $key => $p)
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-5 py-3 text-slate-600">{{ $key + 1 }}</td>
                    <td class="px-5 py-3 font-medium text-slate-800">{{ $p->user->name }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $p->detail->alat->nama_alat ?? '-' }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $p->tanggal_pinjam }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $p->tanggal_kembali }}</td>

                    {{-- STATUS --}}
                    <td class="px-5 py-3">
                        @if($p->status == 'disetujui')
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Disetujui</span>
                        @elseif($p->status == 'menunggu_konfirmasi')
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menunggu Konfirmasi</span>
                        @elseif($p->status == 'dikembalikan')
                            <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">Dikembalikan</span>
                        @elseif($p->status == 'terlambat')
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Terlambat</span>
                        @elseif($p->status == 'ditolak')
                            <span class="bg-gray-100 text-gray-500 text-xs font-semibold px-2.5 py-1 rounded-full">Ditolak</span>
                        @else
                            <span class="text-slate-500">{{ $p->status }}</span>
                        @endif
                    </td>

                    {{-- KONDISI --}}
                    <td class="px-5 py-3">
                        @if($p->pengembalian && $p->pengembalian->kondisi)
                            @php $k = $p->pengembalian->kondisi; @endphp
                            @if($k == 'baik')
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Baik</span>
                            @elseif($k == 'rusak_ringan')
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak Ringan</span>
                            @elseif($k == 'rusak_sedang')
                                <span class="bg-orange-100 text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak Sedang</span>
                            @elseif($k == 'rusak_berat')
                                <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rusak Berat</span>
                            @elseif($k == 'hilang')
                                <span class="bg-red-200 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full">Hilang</span>
                            @endif
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>

                    {{-- DENDA --}}
                    <td class="px-5 py-3">
                        @if($p->pengembalian && $p->pengembalian->denda > 0)
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                Rp {{ number_format($p->pengembalian->denda) }}
                            </span>
                        @elseif($p->status == 'dikembalikan' || $p->status == 'terlambat')
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Tidak ada</span>
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            @if(session('role') == 'admin' || session('role') == 'petugas')
                                @if($p->pengembalian && $p->pengembalian->status == 'menunggu_konfirmasi')
                                    <a href="/{{ session('role') }}/pengembalian/{{ $p->pengembalian->id }}/konfirmasi"
                                       class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        Konfirmasi
                                    </a>
                                    <a href="/{{ session('role') }}/pengembalian/{{ $p->pengembalian->id }}/reject"
                                       onclick="return confirm('Yakin tolak pengembalian ini?')"
                                       class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        Tolak
                                    </a>
                                @elseif($p->status == 'dikembalikan')
                                    <span class="text-slate-400 text-xs">Sudah dikonfirmasi</span>
                                @elseif($p->status == 'terlambat')
                                    <span class="text-red-400 text-xs">Terlambat & dikonfirmasi</span>
                                @elseif($p->pengembalian && $p->pengembalian->status == 'ditolak')
                                    <span class="text-red-400 text-xs">Ditolak</span>
                                @endif
                            @endif
                        </div>
                    </td>

                </tr>
            @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection