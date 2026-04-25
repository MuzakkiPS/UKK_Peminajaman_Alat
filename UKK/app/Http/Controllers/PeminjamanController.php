<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\DetailAlat;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Form pembuatan peminjaman (Hanya untuk Peminjam)
     */
    public function create()
    {
        // Admin/Petugas tidak boleh membuat peminjaman di sini
        if (session('role') !== 'peminjam') {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya peminjam yang dapat membuat pengajuan.');
        }

        $alats = Alat::all();
        return view('peminjam.pinjam', compact('alats'));
    }

    /**
     * Simpan pengajuan peminjaman (Hanya untuk Peminjam)
     */
    public function store(Request $request)
    {
        // Validasi Role
        if (session('role') !== 'peminjam') {
            return back()->with('error', 'Akses ditolak.');
        }

        $userId = session('id');

        // Blokir jika ada denda belum lunas
        $adaDenda = \App\Models\Pengembalian::whereHas('peminjaman', fn ($q) => $q->where('user_id', $userId))
            ->where('denda', '>', 0)
            ->where('status_bayar', 'belum')
            ->exists();

        if ($adaDenda) {
            return back()->with('error', 'Kamu masih memiliki denda yang belum dilunasi. Silakan lunasi terlebih dahulu.');
        }

        // Hitung durasi untuk syarat keterangan
        $durasi = 0;
        if ($request->tanggal_pinjam && $request->tanggal_kembali) {
            $durasi = (strtotime($request->tanggal_kembali) - strtotime($request->tanggal_pinjam)) / 86400;
        }

        // Validasi input
        $rules = [
            'alat_id'         => 'required|exists:alats,id',
            'jumlah'          => 'required|integer|min:1|max:5',
            'tanggal_pinjam'  => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ];

        if ($durasi > 7) {
            $rules['keterangan'] = 'required|string|min:10|max:500';
        }

        $request->validate($rules, [
            'keterangan.required' => 'Keterangan wajib diisi untuk peminjaman lebih dari 7 hari.',
        ]);

        // Cek limit peminjaman (Maksimal 5 unit total)
        $totalDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->whereNotIn('status', ['dikembalikan', 'ditolak']);
        })->sum('jumlah');

        if ($totalDipinjam + $request->jumlah > 5) {
            return back()->with('error', 'Maksimal total 5 unit barang yang bisa dipinjam secara bersamaan.')->withInput();
        }

        $alat = Alat::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia')->withInput();
        }

        // Proses Simpan
        DB::transaction(function () use ($request, $userId, $durasi, $alat) {
            $peminjaman = Peminjaman::create([
                'user_id'         => $userId,
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status'          => 'menunggu',
                'keterangan'      => $durasi > 7 ? $request->keterangan : null,
            ]);

            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'alat_id'       => $request->alat_id,
                'jumlah'        => $request->jumlah,
                'harga'         => $alat->harga,
            ]);

            LogAktivitas::create([
                'user_id'   => $userId,
                'aktivitas' => 'Mengajukan peminjaman alat: ' . $alat->nama_alat,
                'waktu'     => now(),
            ]);
        });

        return redirect('/peminjam/pinjam?alat_id=' . $request->alat_id)
            ->with('success', 'Berhasil mengajukan peminjaman. Silakan tunggu konfirmasi.');
    }

    /**
     * Hapus Peminjaman
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Detail dihapus otomatis jika menggunakan cascade, jika tidak manual:
        DetailPeminjaman::where('peminjaman_id', $id)->delete();
        $peminjaman->delete();

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus data peminjaman ID: ' . $id,
            'waktu'     => now(),
        ]);

        $prefix = session('role') == 'admin' ? 'admin' : 'petugas';
        return redirect("/$prefix/peminjaman")->with('success', 'Data berhasil dihapus');
    }

    // ─── FITUR KHUSUS ADMIN & PETUGAS (EDIT TANGGAL) ──────────────────────────

    public function editTanggal($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status != 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus "menunggu" yang bisa diubah tanggalnya.');
        }

        return view('peminjaman.edit-tanggal', compact('peminjaman'));
    }

    public function updateTanggal(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status != 'menunggu') {
            return back()->with('error', 'Perubahan ditolak karena status sudah berubah.');
        }

        $request->validate([
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $peminjaman->update([
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Mengubah periode tanggal peminjaman ID: ' . $id,
            'waktu'     => now(),
        ]);

        $prefix = session('role') == 'admin' ? 'admin' : 'petugas';
        return redirect("/$prefix/peminjaman")->with('success', 'Tanggal peminjaman berhasil diperbarui');
    }

    // ─── KONFIRMASI (APPROVE / REJECT) ────────────────────────────────────────

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = Peminjaman::with('detail')->findOrFail($id);
                
                if ($peminjaman->status !== 'menunggu') {
                    throw new \Exception('Status peminjaman sudah diproses sebelumnya.');
                }

                $detail = $peminjaman->detail;
                if (!$detail) throw new \Exception('Detail peminjaman tidak ditemukan.');

                // Ambil unit fisik yang siap (kondisi baik & tidak dipinjam)
                $units = DetailAlat::where('alat_id', $detail->alat_id)
                    ->where('kondisi', 'baik')
                    ->where('is_dipinjam', false)
                    ->orderBy('id')
                    ->limit($detail->jumlah)
                    ->get();

                if ($units->count() < $detail->jumlah) {
                    throw new \Exception('Stok fisik alat yang layak (baik) tidak mencukupi.');
                }

                $kodeUnits = $units->pluck('kode_unit')->toArray();

                // Update Status Unit Fisik
                DetailAlat::whereIn('kode_unit', $kodeUnits)->update(['is_dipinjam' => true]);

                // Update Peminjaman & Detail
                $peminjaman->update(['status' => 'disetujui']);
                $detail->update(['kode_unit' => json_encode($kodeUnits)]);

                // Sinkronisasi Stok di tabel Alat
                $alat = Alat::findOrFail($detail->alat_id);
                $alat->syncStok();

                LogAktivitas::create([
                    'user_id'   => session('id'),
                    'aktivitas' => 'Menyetujui peminjaman ID: ' . $id . ' | Unit: ' . implode(', ', $kodeUnits),
                    'waktu'     => now(),
                ]);
            });

            $prefix = session('role') == 'admin' ? 'admin' : 'petugas';
            return redirect("/$prefix/peminjaman")->with('success', 'Peminjaman telah disetujui');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Status peminjaman sudah diproses sebelumnya.');
        }

        $peminjaman->update(['status' => 'ditolak']);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menolak peminjaman ID: ' . $id,
            'waktu'     => now(),
        ]);

        $prefix = session('role') == 'admin' ? 'admin' : 'petugas';
        return redirect("/$prefix/peminjaman")->with('success', 'Peminjaman telah ditolak');
    }

    public function laporan()
    {
        $data = Peminjaman::with(['user', 'detail.alat'])->get();
        return view('laporan.index', compact('data'));
    }
}