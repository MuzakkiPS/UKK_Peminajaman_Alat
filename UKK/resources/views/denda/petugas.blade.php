@extends('layouts.app')

@section('title', 'Data Denda')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-800">Daftar Denda</h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">User</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alat</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kondisi</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Total Denda</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
            @foreach($data as $key => $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-slate-600">{{ $key + 1 }}</td>
                    <td class="px-5 py-3 font-medium text-slate-800">{{ $d->peminjaman->user->name }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $d->peminjaman->detail->alat->nama_alat ?? '-' }}</td>

                    {{-- KONDISI --}}
                    <td class="px-5 py-3">
                        @php $k = $d->kondisi ?? '-'; @endphp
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
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>

                    <td class="px-5 py-3 font-semibold text-red-600">
                        Rp {{ number_format($d->denda) }}
                    </td>

                    <td class="px-5 py-3">
                        @if($d->status_bayar == 'belum')
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                Belum Lunas
                            </span>
                        @else
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                Lunas ({{ $d->metode_pengembalian }})
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-3">
                        @if($d->status_bayar == 'belum')
                            <button onclick="openModal({{ $d->id }})"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition shadow-sm">
                                Lunasi
                            </button>
                        @else
                            <span class="text-slate-400 text-xs italic">Selesai</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL PELUNASAN --}}
<div id="modalBayar" class="hidden fixed inset-0 z-50 overflow-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white p-6 rounded-2xl w-full max-w-md shadow-xl border border-gray-100 mx-4">

        <div class="mb-5">
            <h3 class="text-lg font-bold text-slate-800">Pelunasan Denda</h3>
            <p class="text-xs text-slate-500">Pilih bagaimana user ini melunasi denda administrasinya.</p>
        </div>

        <form id="formBayar" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-3">
                    Metode Pembayaran <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 gap-3">
                    <label class="metode-label flex items-center gap-4 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-100 hover:border-indigo-200 group" id="label-uang">
                        <input type="radio" name="metode" value="uang" required
                               class="w-4 h-4 text-indigo-600 focus:ring-indigo-500"
                               onchange="updateVisualMetode(this)">
                        <div>
                            <p class="font-bold text-sm text-slate-800 group-hover:text-indigo-700">Bayar Tunai / Uang</p>
                            <p class="text-xs text-slate-500">Pelunasan dilakukan secara cash sesuai nominal</p>
                        </div>
                    </label>

                    <label class="metode-label flex items-center gap-4 border-2 rounded-xl px-4 py-3 cursor-pointer transition border-gray-100 hover:border-orange-200 group" id="label-barang">
                        <input type="radio" name="metode" value="barang" required
                               class="w-4 h-4 text-orange-600 focus:ring-orange-500"
                               onchange="updateVisualMetode(this)">
                        <div>
                            <p class="font-bold text-sm text-slate-800 group-hover:text-orange-700">Ganti Barang Baru</p>
                            <p class="text-xs text-slate-500">User mengganti dengan alat yang spesifikasinya sama</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl transition text-sm shadow-sm shadow-indigo-200">
                    Konfirmasi Lunas
                </button>
                <button type="button" onclick="closeModal()"
                        class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 rounded-xl transition text-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    const modal = document.getElementById('modalBayar');
    const form  = document.getElementById('formBayar');

    document.querySelectorAll('.metode-label').forEach(l => {
        l.classList.remove('border-indigo-500', 'bg-indigo-50', 'border-orange-500', 'bg-orange-50');
        l.classList.add('border-gray-100');
    });
    form.reset();

    form.action = `/petugas/denda/${id}/bayar`;
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalBayar').classList.add('hidden');
}

function updateVisualMetode(input) {
    const labelUang   = document.getElementById('label-uang');
    const labelBarang = document.getElementById('label-barang');

    [labelUang, labelBarang].forEach(l => {
        l.classList.remove('border-indigo-500', 'bg-indigo-50', 'border-orange-500', 'bg-orange-50');
        l.classList.add('border-gray-100');
    });

    if (input.value === 'uang') {
        labelUang.classList.remove('border-gray-100');
        labelUang.classList.add('border-indigo-500', 'bg-indigo-50');
    } else {
        labelBarang.classList.remove('border-gray-100');
        labelBarang.classList.add('border-orange-500', 'bg-orange-50');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('modalBayar');
    if (event.target == modal) closeModal();
}
</script>

@endsection