<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\LogAktivitas;
use App\Models\Denda;
use App\Models\Alat;
use App\Models\DetailAlat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    const DENDA_KONDISI = [
        'baik'         => 0,
        'rusak_ringan' => 25,
        'rusak_sedang' => 50,
        'rusak_berat'  => 75,
        'hilang'       => 100,
    ];

    private function getDendaHarian()
    {
        $denda = Denda::where('is_aktif', true)->first()
               ?? Denda::latest()->first();
        return $denda ? $denda->nominal : 5000;
    }

    private function getPrefix()
    {
        return session('role') == 'admin' ? 'admin' : 'petugas';
    }

    // ─── Index & Monitor ──────────────────────────────────────────────────────
    // Menampilkan daftar pengembalian untuk Admin dan Petugas

    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'pengembalian'])
            ->whereIn('status', ['disetujui', 'menunggu_konfirmasi', 'dikembalikan', 'terlambat'])
            ->get();

        return view('pengembalian.index', compact('peminjaman'));
    }

    public function monitor()
    {
        return $this->index();
    }

    // ─── Peminjam: Daftar pinjaman milik user sendiri ─────────────────────────

    public function kembalikanList()
    {
        $peminjaman = Peminjaman::with(['detail.alat', 'pengembalian'])
            ->where('user_id', session('id'))
            ->whereIn('status', ['menunggu', 'disetujui', 'menunggu_konfirmasi'])
            ->get();

        return view('peminjam.kembalikan', compact('peminjaman'));
    }

    // ─── Create Form (Hanya untuk Peminjam) ───────────────────────────────────

    public function create(Request $request)
    {
        // Proteksi: Admin tidak boleh menambah data manual
        if (session('role') != 'peminjam') {
            abort(403, 'Hanya peminjam yang dapat mengajukan pengembalian.');
        }

        $peminjaman   = Peminjaman::with(['user', 'detail.alat'])->findOrFail($request->id);
        $dendaPerHari = $this->getDendaHarian();

        return view('peminjam.form-kembalikan', compact('peminjaman', 'dendaPerHari'));
    }

    // ─── Store (Hanya Peminjam yang mengajukan) ───────────────────────────────

    public function store(Request $request)
    {
        if (session('role') != 'peminjam') {
            abort(403, 'Akses ditolak.');
        }

        $peminjaman       = Peminjaman::findOrFail($request->peminjaman_id);
        $tanggal_kembali  = Carbon::parse($peminjaman->tanggal_kembali);
        $tanggal_sekarang = Carbon::now();
        $denda            = 0;

        // Hitung denda keterlambatan otomatis
        if ($tanggal_sekarang->greaterThan($tanggal_kembali)) {
            $terlambat = $tanggal_sekarang->diffInDays($tanggal_kembali);
            $denda     = $terlambat * $this->getDendaHarian();
        }

        $pengembalianLama = Pengembalian::where('peminjaman_id', $peminjaman->id)
            ->where('status', 'ditolak')
            ->first();

        if ($pengembalianLama) {
            $pengembalianLama->update([
                'tanggal_dikembalikan' => $tanggal_sekarang,
                'kondisi'               => null,
                'denda'                 => $denda,
                'status'                => 'menunggu_konfirmasi',
            ]);
        } else {
            Pengembalian::create([
                'peminjaman_id'        => $peminjaman->id,
                'tanggal_dikembalikan' => $tanggal_sekarang,
                'kondisi'               => null,
                'denda'                 => $denda,
                'status'                => 'menunggu_konfirmasi',
            ]);
        }

        $peminjaman->update(['status' => 'menunggu_konfirmasi']);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Mengajukan pengembalian alat, peminjaman ID: ' . $peminjaman->id,
            'waktu'     => now(),
        ]);

        return redirect('/peminjam/kembalikan')->with('success', 'Pengembalian berhasil diajukan, silakan tunggu konfirmasi petugas.');
    }

    // ─── Konfirmasi form (Untuk Admin/Petugas) ───────────────────────────────

    public function konfirmasiForm($id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.detail.alat'])
            ->findOrFail($id);
        $dendaPerHari = $this->getDendaHarian();

        $detail       = $pengembalian->peminjaman->detail;
        $unitDipinjam = collect();

        if ($detail && $detail->kode_unit) {
            $kodeUnits    = json_decode($detail->kode_unit, true) ?? [$detail->kode_unit];
            $unitDipinjam = DetailAlat::whereIn('kode_unit', $kodeUnits)->get();
        }

        return view('pengembalian.konfirmasi', compact('pengembalian', 'dendaPerHari', 'unitDipinjam'));
    }

    // ─── Approve (Proses Utama Admin menyelesaikan pengembalian) ──────────────

    public function approve(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_sedang,rusak_berat,hilang',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pengembalian = Pengembalian::findOrFail($id);
            $peminjaman   = Peminjaman::with('detail')->findOrFail($pengembalian->peminjaman_id);

            // Hitung denda berdasarkan kondisi alat
            $hargaAlat    = $peminjaman->detail->harga ?? 0;
            $persen       = self::DENDA_KONDISI[$request->kondisi];
            $dendaKondisi = $hargaAlat * $persen / 100;
            $dendaAwal    = $pengembalian->denda; // Denda keterlambatan dari fungsi store
            $totalDenda   = $dendaAwal + $dendaKondisi;

            $statusBaru = $dendaAwal > 0 ? 'terlambat' : 'dikembalikan';

            $pengembalian->update([
                'kondisi' => $request->kondisi,
                'denda'   => $totalDenda,
                'status'  => $statusBaru,
            ]);

            $peminjaman->update(['status' => 'dikembalikan']);

            $detail = $peminjaman->detail;

            // Update status unit fisik dan sinkronisasi stok
            if ($detail && $detail->kode_unit) {
                $kodeUnits = json_decode($detail->kode_unit, true) ?? [$detail->kode_unit];

                DetailAlat::whereIn('kode_unit', $kodeUnits)->update([
                    'kondisi'     => $request->kondisi,
                    'is_dipinjam' => false,
                ]);

                $alat = Alat::findOrFail($detail->alat_id);
                $alat->syncStok();
            }

            LogAktivitas::create([
                'user_id'   => session('id'),
                'aktivitas' => 'Konfirmasi pengembalian ID: ' . $id . ', kondisi: ' . $request->kondisi . ', total denda: Rp' . number_format($totalDenda),
                'waktu'     => now(),
            ]);
        });

        $prefix = $this->getPrefix();
        return redirect("/$prefix/pengembalian")->with('success', 'Pengembalian berhasil dikonfirmasi.');
    }

    // ─── Reject ───────────────────────────────────────────────────────────────

    public function reject($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman   = Peminjaman::findOrFail($pengembalian->peminjaman_id);

        $pengembalian->update(['status' => 'ditolak']);
        $peminjaman->update(['status' => 'disetujui']);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menolak pengembalian ID: ' . $id,
            'waktu'     => now(),
        ]);

        $prefix = $this->getPrefix();
        return redirect("/$prefix/pengembalian")->with('success', 'Pengembalian ditolak.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus data pengembalian ID: ' . $id,
            'waktu'     => now(),
        ]);

        $pengembalian->delete();

        $prefix = $this->getPrefix();
        return redirect("/$prefix/pengembalian")->with('success', 'Data pengembalian berhasil dihapus.');
    }
}