<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;
        $tab          = $request->tab ?? 'peminjaman';

        $queryPeminjaman = Peminjaman::with(['user', 'detail.alat'])
            ->whereNotIn('status', ['menunggu']);
        if ($tanggalMulai && $tanggalAkhir) {
            $queryPeminjaman->whereBetween('tanggal_pinjam', [$tanggalMulai, $tanggalAkhir]);
        }
        $dataPeminjaman = $queryPeminjaman->latest()->get();

        
        $queryPengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.detail.alat'])
            ->whereIn('status', ['dikembalikan', 'terlambat']);
        if ($tanggalMulai && $tanggalAkhir) {
            $queryPengembalian->whereBetween('tanggal_dikembalikan', [$tanggalMulai, $tanggalAkhir]);
        }
        $dataPengembalian = $queryPengembalian->latest()->get();

        return view('laporan.index', compact(
            'dataPeminjaman',
            'dataPengembalian',
            'tanggalMulai',
            'tanggalAkhir',
            'tab'
        ));
    }
}