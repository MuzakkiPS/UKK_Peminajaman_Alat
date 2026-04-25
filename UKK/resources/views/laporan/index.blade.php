@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<div class="flex justify-end mb-3">
    <button onclick="exportExcel()"
        class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export Excel
    </button>
</div>

{{-- FILTER TANGGAL --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-4">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Filter
            </button>
            @if($tanggalMulai || $tanggalAkhir)
            <a href="{{ route('laporan.index', ['tab' => $tab]) }}"
               class="bg-gray-100 hover:bg-gray-200 text-slate-600 text-sm font-semibold px-4 py-2 rounded-lg transition">
                Reset
            </a>
            @endif
        </div>

        @if($tanggalMulai && $tanggalAkhir)
        <p class="text-xs text-slate-400 self-end">
            Menampilkan data:
            <span class="text-slate-600 font-medium">
                {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d M Y') }}
                — {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d M Y') }}
            </span>
        </p>
        @endif
    </form>
</div>

{{-- TAB NAVIGASI --}}
<div class="flex gap-1 mb-5 bg-gray-100 p-1 rounded-xl w-fit">
    <a href="{{ route('laporan.index', array_merge(request()->query(), ['tab' => 'peminjaman'])) }}"
       class="px-5 py-2 rounded-lg text-sm font-semibold transition
              {{ $tab === 'peminjaman' ? 'bg-white text-sky-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
        Peminjaman
        <span class="ml-1.5 text-xs px-1.5 py-0.5 rounded-full
                     {{ $tab === 'peminjaman' ? 'bg-sky-100 text-sky-600' : 'bg-gray-200 text-slate-500' }}">
            {{ $dataPeminjaman->count() }}
        </span>
    </a>
    <a href="{{ route('laporan.index', array_merge(request()->query(), ['tab' => 'pengembalian'])) }}"
       class="px-5 py-2 rounded-lg text-sm font-semibold transition
              {{ $tab === 'pengembalian' ? 'bg-white text-sky-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
        Pengembalian
        <span class="ml-1.5 text-xs px-1.5 py-0.5 rounded-full
                     {{ $tab === 'pengembalian' ? 'bg-sky-100 text-sky-600' : 'bg-gray-200 text-slate-500' }}">
            {{ $dataPengembalian->count() }}
        </span>
    </a>
</div>

{{-- TABEL PEMINJAMAN --}}
@if($tab === 'peminjaman')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    @if($dataPeminjaman->isEmpty())
        <div class="p-10 text-center text-slate-400 text-sm">Tidak ada data peminjaman.</div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Peminjam</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Alat</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Jumlah</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Tgl Pinjam</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Tgl Kembali</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($dataPeminjaman as $i => $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-slate-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-slate-700">{{ $p->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->detail->alat->nama_alat ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->detail->jumlah ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->tanggal_pinjam }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->tanggal_kembali }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColor = match($p->status) {
                                'disetujui'           => 'bg-blue-100 text-blue-700',
                                'menunggu_konfirmasi' => 'bg-yellow-100 text-yellow-700',
                                'dikembalikan'        => 'bg-green-100 text-green-700',
                                'terlambat'           => 'bg-red-100 text-red-700',
                                'ditolak'             => 'bg-gray-100 text-gray-500',
                                default               => 'bg-gray-100 text-gray-500',
                            };
                            $statusLabel = match($p->status) {
                                'disetujui'           => 'Disetujui',
                                'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                'dikembalikan'        => 'Dikembalikan',
                                'terlambat'           => 'Terlambat',
                                'ditolak'             => 'Ditolak',
                                default               => ucfirst(str_replace('_', ' ', $p->status)),
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endif

{{-- TABEL PENGEMBALIAN --}}
@if($tab === 'pengembalian')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    @if($dataPengembalian->isEmpty())
        <div class="p-10 text-center text-slate-400 text-sm">Tidak ada data pengembalian.</div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Peminjam</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Alat</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Tgl Dikembalikan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Kondisi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Denda</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($dataPengembalian as $i => $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-slate-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-slate-700">{{ $p->peminjaman->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->peminjaman->detail->alat->nama_alat ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->tanggal_dikembalikan }}</td>

                    {{-- KONDISI --}}
                    <td class="px-4 py-3">
                        @php $k = $p->kondisi ?? '-'; @endphp
                        @if($k == 'baik')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Baik</span>
                        @elseif($k == 'rusak_ringan')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Rusak Ringan</span>
                        @elseif($k == 'rusak_sedang')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">Rusak Sedang</span>
                        @elseif($k == 'rusak_berat')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Rusak Berat</span>
                        @elseif($k == 'hilang')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-200 text-red-800">Hilang</span>
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>

                    {{-- DENDA --}}
                    <td class="px-4 py-3">
                        @if($p->denda > 0)
                            <span class="text-red-600 font-semibold">
                                Rp {{ number_format($p->denda, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </td>

                    {{-- STATUS --}}
                    <td class="px-4 py-3">
                        @if($p->status == 'dikembalikan')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Dikembalikan</span>
                        @elseif($p->status == 'terlambat')
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Terlambat</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endif

@endsection

{{-- SheetJS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
function exportExcel() {
    const wb = XLSX.utils.book_new();

    const styleHeader = {
        font:      { bold: true, color: { rgb: 'FFFFFF' }, sz: 11 },
        fill:      { fgColor: { rgb: '2563EB' } },
        alignment: { horizontal: 'left', vertical: 'center', wrapText: true },
        border: {
            top:    { style: 'thin', color: { rgb: 'BFDBFE' } },
            bottom: { style: 'thin', color: { rgb: 'BFDBFE' } },
            left:   { style: 'thin', color: { rgb: 'BFDBFE' } },
            right:  { style: 'thin', color: { rgb: 'BFDBFE' } },
        }
    };

    const styleRowEven = {
        fill:      { fgColor: { rgb: 'EFF6FF' } },
        alignment: { horizontal: 'left', vertical: 'center' },
        border: {
            top:    { style: 'thin', color: { rgb: 'DBEAFE' } },
            bottom: { style: 'thin', color: { rgb: 'DBEAFE' } },
            left:   { style: 'thin', color: { rgb: 'DBEAFE' } },
            right:  { style: 'thin', color: { rgb: 'DBEAFE' } },
        }
    };

    const styleRowOdd = {
        fill:      { fgColor: { rgb: 'FFFFFF' } },
        alignment: { horizontal: 'left', vertical: 'center' },
        border: {
            top:    { style: 'thin', color: { rgb: 'DBEAFE' } },
            bottom: { style: 'thin', color: { rgb: 'DBEAFE' } },
            left:   { style: 'thin', color: { rgb: 'DBEAFE' } },
            right:  { style: 'thin', color: { rgb: 'DBEAFE' } },
        }
    };

    const styleDenda = {
        font:      { color: { rgb: 'DC2626' }, bold: true },
        fill:      { fgColor: { rgb: 'FEF2F2' } },
        alignment: { horizontal: 'left', vertical: 'center' },
        numFmt:    '"Rp "#,##0',
        border: {
            top:    { style: 'thin', color: { rgb: 'FECACA' } },
            bottom: { style: 'thin', color: { rgb: 'FECACA' } },
            left:   { style: 'thin', color: { rgb: 'FECACA' } },
            right:  { style: 'thin', color: { rgb: 'FECACA' } },
        }
    };

    function colLetter(n) {
        let s = '';
        while (n >= 0) {
            s = String.fromCharCode(65 + (n % 26)) + s;
            n = Math.floor(n / 26) - 1;
        }
        return s;
    }

    function applyStyles(ws, numRows, numCols, dendaColIndex = -1) {
        for (let c = 0; c < numCols; c++) {
            const addr = colLetter(c) + '1';
            if (ws[addr]) ws[addr].s = styleHeader;
        }
        for (let r = 2; r <= numRows + 1; r++) {
            const baseStyle = (r % 2 === 0) ? styleRowEven : styleRowOdd;
            for (let c = 0; c < numCols; c++) {
                const addr = colLetter(c) + r;
                if (!ws[addr]) continue;
                if (dendaColIndex >= 0 && c === dendaColIndex && ws[addr].v > 0) {
                    ws[addr].s = styleDenda;
                    ws[addr].t = 'n';
                } else {
                    ws[addr].s = baseStyle;
                }
            }
        }
    }

    // ── Sheet Peminjaman ──
    const headerPeminjaman = ['No', 'Peminjam', 'Alat', 'Jumlah', 'Tanggal Pinjam', 'Tanggal Kembali', 'Status'];
    const peminjamanData   = [headerPeminjaman];

    @foreach($dataPeminjaman as $i => $p)
    peminjamanData.push([
        {{ $i + 1 }},
        "{{ addslashes($p->user->name ?? '-') }}",
        "{{ addslashes($p->detail->alat->nama_alat ?? '-') }}",
        {{ $p->detail->jumlah ?? 0 }},
        "{{ $p->tanggal_pinjam }}",
        "{{ $p->tanggal_kembali }}",
        "{{ $p->status === 'ditolak' ? 'Ditolak' : 'Disetujui' }}"
    ]);
    @endforeach

    const wsPeminjaman = XLSX.utils.aoa_to_sheet(peminjamanData);
    wsPeminjaman['!cols'] = [
        { wch: 5 }, { wch: 28 }, { wch: 28 }, { wch: 10 },
        { wch: 18 }, { wch: 18 }, { wch: 14 }
    ];
    wsPeminjaman['!rows'] = [{ hpt: 22 }];
    applyStyles(wsPeminjaman, peminjamanData.length - 1, headerPeminjaman.length);
    XLSX.utils.book_append_sheet(wb, wsPeminjaman, 'Peminjaman');

    // ── Sheet Pengembalian ──
    const headerPengembalian = ['No', 'Peminjam', 'Alat', 'Tanggal Dikembalikan', 'Kondisi', 'Denda', 'Status'];
    const pengembalianData   = [headerPengembalian];

    @foreach($dataPengembalian as $i => $p)
    pengembalianData.push([
        {{ $i + 1 }},
        "{{ addslashes($p->peminjaman->user->name ?? '-') }}",
        "{{ addslashes($p->peminjaman->detail->alat->nama_alat ?? '-') }}",
        "{{ $p->tanggal_dikembalikan }}",
        "{{ match($p->kondisi) {
            'baik'         => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_sedang' => 'Rusak Sedang',
            'rusak_berat'  => 'Rusak Berat',
            'hilang'       => 'Hilang',
            default        => '-'
        } }}",
        {{ $p->denda ?? 0 }},
        "{{ $p->status === 'terlambat' ? 'Terlambat' : 'Dikembalikan' }}"
    ]);
    @endforeach

    const wsPengembalian = XLSX.utils.aoa_to_sheet(pengembalianData);
    wsPengembalian['!cols'] = [
        { wch: 5 }, { wch: 28 }, { wch: 28 }, { wch: 22 },
        { wch: 16 }, { wch: 20 }, { wch: 16 }
    ];
    wsPengembalian['!rows'] = [{ hpt: 22 }];
    applyStyles(wsPengembalian, pengembalianData.length - 1, headerPengembalian.length, 5);
    XLSX.utils.book_append_sheet(wb, wsPengembalian, 'Pengembalian');

    // ── Nama file ──
    const tanggalMulai = "{{ $tanggalMulai ?? '' }}";
    const tanggalAkhir = "{{ $tanggalAkhir ?? '' }}";
    const namaFile = tanggalMulai && tanggalAkhir
        ? `laporan_${tanggalMulai}_sd_${tanggalAkhir}.xlsx`
        : 'laporan_semua.xlsx';

    XLSX.writeFile(wb, namaFile);
}
</script>