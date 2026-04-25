@extends('layouts.app')

@section('title', 'Kelola Denda')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Tarif Denda</h2>
    <a href="/admin/denda/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
        + Tambah Tarif
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-gray-50 border-b">
                <th class="p-4 font-semibold text-gray-700">Nama Tarif</th>
                <th class="p-4 font-semibold text-gray-700">Berlaku Mulai</th>
                <th class="p-4 font-semibold text-gray-700">Nilai Tarif</th>
                <th class="p-4 font-semibold text-gray-700">Status</th>
                <th class="p-4 font-semibold text-gray-700 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dendas as $d)
            <tr class="border-b hover:bg-gray-50 transition">
                <td class="p-4">
                    <span class="block font-medium text-gray-900">{{ $d->nama }}</span>
                    <span class="text-xs text-gray-500">{{ $d->keterangan ?? 'Tidak ada keterangan' }}</span>
                </td>
                <td class="p-4 text-gray-600">
                    {{ \Carbon\Carbon::parse($d->berlaku_mulai)->format('d M Y') }}
                </td>
                <td class="p-4 font-bold text-blue-600">
                    Rp{{ number_format($d->nominal) }}
                </td>
                <td class="p-4">
                    @if($d->is_aktif)
                        <span class="px-2 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-full">AKTIF</span>
                    @else
                        <span class="px-2 py-1 text-xs font-bold bg-gray-100 text-gray-400 rounded-full">NON-AKTIF</span>
                    @endif
                </td>
                <td class="p-4 text-center">
                    <div class="flex justify-center gap-3">
                        <a href="/admin/denda/{{ $d->id }}/edit" class="text-yellow-500 hover:text-yellow-600 font-medium">Edit</a>
                        <form action="/admin/denda/{{ $d->id }}" method="POST" onsubmit="return confirm('Hapus tarif ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-600 font-medium">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection