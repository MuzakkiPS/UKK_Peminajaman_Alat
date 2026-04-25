@extends('layouts.app')

@section('title', 'Konfirmasi Pengembalian')

@section('content')

<a href="/{{ session('role') }}/pengembalian"
   class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 font-medium mb-5 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Kembali
</a>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-lg mx-auto">

    <h2 class="text-lg font-bold text-slate-800 mb-1">Konfirmasi Pengembalian</h2>
    <p class="text-sm text-slate-500 mb-6">Periksa kondisi alat yang dikembalikan, lalu pilih kondisinya.</p>

    @php
        $hargaAlat = $pengembalian->peminjaman->detail->harga ?? 0;
    @endphp

    {{-- INFO PEMINJAMAN --}}
    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-5 space-y-2 text-sm">
        <div class="flex justify-between">
            <span class="text-slate-500">Peminjam</span>
            <span class="font-semibold text-slate-800">{{ $pengembalian->peminjaman->user->name }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Alat</span>
            <span class="font-semibold text-slate-800">{{ $pengembalian->peminjaman->detail->alat->nama_alat ?? '-' }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Jumlah</span>
            <span class="font-semibold text-slate-800">{{ $pengembalian->peminjaman->detail->jumlah ?? '-' }} unit</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Harga Alat</span>
            <span class="font-semibold text-slate-800">Rp {{ number_format($hargaAlat) }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Tanggal Pinjam</span>
            <span class="font-semibold text-slate-800">{{ $pengembalian->peminjaman->tanggal_pinjam }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Batas Kembali</span>
            <span class="font-semibold text-slate-800">{{ $pengembalian->peminjaman->tanggal_kembali }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Dikembalikan</span>
            <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($pengembalian->tanggal_dikembalikan)->format('d M Y') }}</span>
        </div>
        @if($pengembalian->denda > 0)
        <div class="flex justify-between pt-2 border-t border-slate-200">
            <span class="text-red-500 font-medium">Denda Keterlambatan</span>
            <span class="font-bold text-red-600">Rp {{ number_format($pengembalian->denda) }}</span>
        </div>
        @endif
    </div>

    {{-- PREVIEW TOTAL DENDA --}}
    <div id="info-denda" class="hidden mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm">
        <p class="font-semibold text-red-700 mb-2">Rincian Denda</p>
        <div class="space-y-1 text-xs text-red-600">
            <div class="flex justify-between">
                <span>Denda keterlambatan</span>
                <span>Rp {{ number_format($pengembalian->denda) }}</span>
            </div>
            <div class="flex justify-between">
                <span id="label-denda-kondisi">Denda kondisi</span>
                <span id="nilai-denda-kondisi">Rp 0</span>
            </div>
            <div class="flex justify-between font-bold text-red-700 pt-1.5 border-t border-red-200 text-sm">
                <span>Total Denda</span>
                <span id="total-denda">Rp 0</span>
            </div>
        </div>
    </div>

    {{-- VALIDASI ERROR --}}
    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form action="/{{ session('role') }}/pengembalian/{{ $pengembalian->id }}/approve" method="POST">
        @csrf

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-3">
                Kondisi Alat <span class="text-red-500">*</span>
            </label>

            <div class="grid grid-cols-2 gap-3">

                {{-- Baik --}}
                <label class="kondisi-label flex items-center gap-3 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-200 hover:border-green-300"
                       data-value="baik" data-persen="0" data-label="Tidak ada denda kondisi">
                    <input type="radio" name="kondisi" value="baik"
                           {{ old('kondisi') == 'baik' ? 'checked' : '' }}
                           onchange="pilihanKondisi(this)">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Baik</p>
                        <p class="text-xs text-slate-500">Tidak ada denda</p>
                    </div>
                </label>

                {{-- Rusak Ringan --}}
                <label class="kondisi-label flex items-center gap-3 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-200 hover:border-yellow-300"
                       data-value="rusak_ringan" data-persen="25" data-label="Denda rusak ringan (25%)">
                    <input type="radio" name="kondisi" value="rusak_ringan"
                           {{ old('kondisi') == 'rusak_ringan' ? 'checked' : '' }}
                           onchange="pilihanKondisi(this)">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Rusak Ringan</p>
                        <p class="text-xs text-slate-500">Denda 25% harga alat</p>
                    </div>
                </label>

                {{-- Rusak Sedang --}}
                <label class="kondisi-label flex items-center gap-3 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-200 hover:border-orange-300"
                       data-value="rusak_sedang" data-persen="50" data-label="Denda rusak sedang (50%)">
                    <input type="radio" name="kondisi" value="rusak_sedang"
                           {{ old('kondisi') == 'rusak_sedang' ? 'checked' : '' }}
                           onchange="pilihanKondisi(this)">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Rusak Sedang</p>
                        <p class="text-xs text-slate-500">Denda 50% harga alat</p>
                    </div>
                </label>

                {{-- Rusak Berat --}}
                <label class="kondisi-label flex items-center gap-3 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-200 hover:border-red-300"
                       data-value="rusak_berat" data-persen="75" data-label="Denda rusak berat (75%)">
                    <input type="radio" name="kondisi" value="rusak_berat"
                           {{ old('kondisi') == 'rusak_berat' ? 'checked' : '' }}
                           onchange="pilihanKondisi(this)">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Rusak Berat</p>
                        <p class="text-xs text-slate-500">Denda 75% harga alat</p>
                    </div>
                </label>

                {{-- Hilang (full width) --}}
                <label class="kondisi-label col-span-2 flex items-center gap-3 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-200 hover:border-red-500"
                       data-value="hilang" data-persen="100" data-label="Denda hilang (100%)">
                    <input type="radio" name="kondisi" value="hilang"
                           {{ old('kondisi') == 'hilang' ? 'checked' : '' }}
                           onchange="pilihanKondisi(this)">
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Hilang</p>
                        <p class="text-xs text-slate-500">Denda 100% harga alat</p>
                    </div>
                </label>

            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 rounded-lg transition text-sm">
                Konfirmasi Pengembalian
            </button>
            <a href="/{{ session('role') }}/pengembalian"
               class="flex-1 text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2.5 rounded-lg transition text-sm">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    const hargaAlat      = {{ $hargaAlat }};
    const dendaTerlambat = {{ $pengembalian->denda }};

    const colorMap = {
        baik:         ['border-green-500',  'bg-green-50'],
        rusak_ringan: ['border-yellow-400', 'bg-yellow-50'],
        rusak_sedang: ['border-orange-500', 'bg-orange-50'],
        rusak_berat:  ['border-red-400',    'bg-red-50'],
        hilang:       ['border-red-600',    'bg-red-100'],
    };

    const allColors = [
        'border-green-500', 'bg-green-50',
        'border-yellow-400', 'bg-yellow-50',
        'border-orange-500', 'bg-orange-50',
        'border-red-400', 'bg-red-50',
        'border-red-600', 'bg-red-100',
    ];

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function pilihanKondisi(el) {
        const label        = el.closest('label');
        const persen       = parseFloat(label.dataset.persen);
        const labelTeks    = label.dataset.label;
        const nilai        = el.value;
        const dendaKondisi = hargaAlat * persen / 100;
        const totalDenda   = dendaTerlambat + dendaKondisi;

        document.querySelectorAll('.kondisi-label').forEach(lbl => {
            lbl.classList.remove(...allColors);
        });

        label.classList.add(...colorMap[nilai]);

        const infoDenda = document.getElementById('info-denda');
        if (persen > 0 || dendaTerlambat > 0) {
            infoDenda.classList.remove('hidden');
            document.getElementById('label-denda-kondisi').textContent = labelTeks;
            document.getElementById('nilai-denda-kondisi').textContent = formatRupiah(dendaKondisi);
            document.getElementById('total-denda').textContent = formatRupiah(totalDenda);
        } else {
            infoDenda.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="kondisi"]:checked');
        if (checked) pilihanKondisi(checked);
    });
</script>

@endsection