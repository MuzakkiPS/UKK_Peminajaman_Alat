@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">Data Peminjaman</h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            {{-- HEADER --}}
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">User</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alat</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Harga</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jumlah</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Pinjam</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Kembali</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Keterangan</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>

            {{-- BODY --}}
            <tbody class="divide-y divide-gray-100">
            @foreach($peminjaman as $key => $p)
                @php
                    $durasi = 0;
                    if ($p->tanggal_pinjam && $p->tanggal_kembali) {
                        $durasi = (strtotime($p->tanggal_kembali) - strtotime($p->tanggal_pinjam)) / 86400;
                    }
                @endphp
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-5 py-3 text-slate-600">{{ $key + 1 }}</td>

                    <td class="px-5 py-3 font-medium text-slate-800">
                        {{ $p->user->name }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ $p->detail->alat->nama_alat ?? '-' }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        Rp {{ number_format($p->detail->harga ?? 0) }}
                    </td>

                    <td class="px-5 py-3 text-slate-600 text-center">
                        {{ $p->detail->jumlah ?? '-' }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ $p->tanggal_pinjam }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ $p->tanggal_kembali }}
                        @if($durasi > 7)
                            <span class="ml-1 text-xs bg-amber-100 text-amber-700 font-semibold px-1.5 py-0.5 rounded">
                                {{ (int)$durasi }} hari
                            </span>
                        @endif
                    </td>

                    {{-- KETERANGAN --}}
                    <td class="px-5 py-3 text-slate-600 max-w-xs">
                        @if($p->keterangan)
                            <span class="inline-flex items-center gap-1 text-xs text-amber-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                                <span class="truncate" title="{{ $p->keterangan }}">{{ Str::limit($p->keterangan, 40) }}</span>
                            </span>
                        @else
                            <span class="text-slate-300">-</span>
                        @endif
                    </td>

                    {{-- STATUS --}}
                    <td class="px-5 py-3">
                        @if($p->status == 'menunggu')
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Disetujui</span>
                        @elseif($p->status == 'ditolak')
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Ditolak</span>
                        @elseif($p->status == 'menunggu_konfirmasi')
                            <span class="bg-orange-100 text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menunggu Konfirmasi</span>
                        @elseif($p->status == 'dikembalikan')
                            <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">Dikembalikan</span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">

                            @if((session('role') == 'admin' || session('role') == 'petugas') && $p->status == 'menunggu')
                                <a href="/{{ session('role') }}/peminjaman/{{ $p->id }}/edit-tanggal"
                                   class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Edit
                                </a>
                                <a href="/{{ session('role') }}/peminjaman/{{ $p->id }}/approve"
                                   class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Setujui
                                </a>
                                <a href="/{{ session('role') }}/peminjaman/{{ $p->id }}/reject"
                                   class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Tolak
                                </a>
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