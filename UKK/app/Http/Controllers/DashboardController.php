<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DetailPeminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = session('role');

        // ADMIN
        if ($role == 'admin') {

            // Statistik utama
            $totalUser          = User::count();
            $totalAlat          = Alat::count();
            $totalPeminjaman    = Peminjaman::count();
            $peminjamanMenunggu = Peminjaman::where('status', 'menunggu')->count();
            $totalPengembalian  = Pengembalian::count();

            // Donut chart — status peminjaman
            $statusPeminjaman = [
                'menunggu'             => Peminjaman::where('status', 'menunggu')->count(),
                'disetujui'            => Peminjaman::where('status', 'disetujui')->count(),
                'ditolak'              => Peminjaman::where('status', 'ditolak')->count(),
                'menunggu_konfirmasi'  => Peminjaman::where('status', 'menunggu_konfirmasi')->count(),
                'dikembalikan'         => Peminjaman::where('status', 'dikembalikan')->count(),
            ];

            // Bar chart — peminjaman per bulan (12 bulan terakhir)
            $peminjamanPerBulan = [];
            $labelBulan = [];
            for ($i = 11; $i >= 0; $i--) {
                $bulan = Carbon::now()->subMonths($i);
                $labelBulan[] = $bulan->translatedFormat('M Y');
                $peminjamanPerBulan[] = Peminjaman::whereYear('tanggal_pinjam', $bulan->year)
                    ->whereMonth('tanggal_pinjam', $bulan->month)
                    ->count();
            }

            // Bar chart — top 5 alat paling sering dipinjam
            $topAlat = DetailPeminjaman::selectRaw('alat_id, SUM(jumlah) as total')
                ->groupBy('alat_id')
                ->orderByDesc('total')
                ->limit(5)
                ->with('alat')
                ->get();

            // Donut chart — kondisi pengembalian
            $kondisiPengembalian = [
                'normal'       => Pengembalian::where('kondisi', 'normal')->count(),
                'rusak_ringan' => Pengembalian::where('kondisi', 'rusak_ringan')->count(),
                'rusak'        => Pengembalian::where('kondisi', 'rusak')->count(),
                'hilang'       => Pengembalian::where('kondisi', 'hilang')->count(),
            ];

            return view('dashboard.dashboard', compact(
                'totalUser', 'totalAlat', 'totalPeminjaman',
                'peminjamanMenunggu', 'totalPengembalian',
                'statusPeminjaman', 'peminjamanPerBulan', 'labelBulan',
                'topAlat', 'kondisiPengembalian'
            ));
        }

        // PETUGAS
        if ($role == 'petugas') {
            $peminjamanMenunggu  = Peminjaman::where('status', 'menunggu')->count();
            $peminjamanDisetujui = Peminjaman::where('status', 'disetujui')->count();
            $peminjamanDitolak   = Peminjaman::where('status', 'ditolak')->count();
            $totalPengembalian   = Pengembalian::count();

            // 10 peminjaman terbaru
            $peminjamanTerbaru = Peminjaman::with(['user', 'detail.alat'])
                ->latest()
                ->limit(10)
                ->get();

            // Pengembalian menunggu konfirmasi
            $menungguKonfirmasi = Peminjaman::with(['user', 'detail.alat'])
                ->where('status', 'menunggu_konfirmasi')
                ->latest()
                ->get();

            return view('dashboard.dashboard', compact(
                'peminjamanMenunggu', 'peminjamanDisetujui',
                'peminjamanDitolak', 'totalPengembalian',
                'peminjamanTerbaru', 'menungguKonfirmasi'
            ));
        }

        // PEMINJAM
        if ($role == 'peminjam') {
            $userId = session('id');

            // Preview 3 peminjaman aktif, urut paling dekat jatuh tempo
            $peminjamanAktifList = Peminjaman::with('detail.alat')
                ->where('user_id', $userId)
                ->where('status', 'disetujui')
                ->orderBy('tanggal_kembali', 'asc')
                ->limit(3)
                ->get();

            return view('peminjam.dashboard', [
                'peminjamanSaya'      => Peminjaman::where('user_id', $userId)->count(),
                'peminjamanAktif'     => Peminjaman::where('user_id', $userId)->where('status', 'disetujui')->count(),
                'totalAlat'           => Alat::count(),
                'peminjamanAktifList' => $peminjamanAktifList,
            ]);
        }

        return view('dashboard.dashboard');
    }
}