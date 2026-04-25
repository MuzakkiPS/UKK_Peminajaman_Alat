<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\DetailAlat;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AlatController extends Controller
{
    // ─── Admin: list semua alat ───────────────────────────────────────────────

    public function index()
    {
        $alats = Alat::with('kategori')->withCount([
            'detailAlat',
            'detailAlat as unit_baik_count'    => fn ($q) => $q->where('kondisi', 'baik'),
            'detailAlat as unit_rusak_count'   => fn ($q) => $q->where('kondisi', 'rusak'),
            'detailAlat as unit_hilang_count'  => fn ($q) => $q->where('kondisi', 'hilang'),
        ])->get();

        return view('alat.index', compact('alats'));
    }

    // ─── Peminjam: katalog alat ───────────────────────────────────────────────

    public function daftarAlat(Request $request)
    {
        $query = Alat::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                  ->orWhereHas('kategori', fn ($q2) => $q2->where('nama_kategori', 'like', "%{$search}%"));
            });
        }

        $alats = $query->where('stok', '>', 0)
                       ->orderBy('nama_alat')
                       ->paginate(12)
                       ->withQueryString();

        return view('peminjam.daftar-alat', compact('alats'));
    }

    // ─── Create ───────────────────────────────────────────────────────────────

    public function create()
    {
        $kategoris = Kategori::all();
        return view('alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_alat'   => 'required',
            'stok'        => 'required|integer|min:1',
            'harga'       => 'required|numeric',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('alat', 'public');
            }

            $alat = Alat::create([
                'kategori_id' => $request->kategori_id,
                'nama_alat'   => $request->nama_alat,
                'stok'        => $request->stok,  
                'harga'       => $request->harga,
                'foto'        => $fotoPath,
                'deskripsi'   => $request->deskripsi,
            ]);

            // Generate unit sebanyak stok
            $this->generateUnits($alat, $request->stok);

            // Sync stok dari unit yang baik
            $alat->syncStok();

            LogAktivitas::create([
                'user_id'   => session('id'),
                'aktivitas' => 'Menambahkan alat: ' . $request->nama_alat . ' (' . $request->stok . ' unit)',
                'waktu'     => now(),
            ]);
        });

        return redirect('/admin/alat')->with('success', 'Alat berhasil ditambahkan');
    }

    // ─── Edit & Update ────────────────────────────────────────────────────────

    public function edit($id)
    {
        $alat      = Alat::with('detailAlat')->findOrFail($id);
        $kategoris = Kategori::all();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id'    => 'required',
            'nama_alat'      => 'required',
            'tambah_stok'    => 'nullable|integer|min:0',  
            'harga'          => 'required|numeric',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'      => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $id) {
            $alat = Alat::findOrFail($id);

            if ($request->hasFile('foto')) {
                if ($alat->foto) {
                    Storage::disk('public')->delete($alat->foto);
                }
                $alat->foto = $request->file('foto')->store('alat', 'public');
            }

            $alat->update([
                'kategori_id' => $request->kategori_id,
                'nama_alat'   => $request->nama_alat,
                'harga'       => $request->harga,
                'deskripsi'   => $request->deskripsi,
                'foto'        => $alat->foto,
            ]);

            // Tambah unit baru jika ada penambahan stok
            $tambah = (int) $request->tambah_stok;
            if ($tambah > 0) {
                $this->generateUnits($alat, $tambah);
            }

            // Sync stok
            $alat->syncStok();

            LogAktivitas::create([
                'user_id'   => session('id'),
                'aktivitas' => 'Mengupdate alat: ' . $request->nama_alat
                             . ($tambah > 0 ? " (+{$tambah} unit baru)" : ''),
                'waktu'     => now(),
            ]);
        });

        return redirect('/admin/alat')->with('success', 'Alat berhasil diupdate');
    }

    // ─── Delete ───────────────────────────────────────────────────────────────

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus alat: ' . $alat->nama_alat,
            'waktu'     => now(),
        ]);

        $alat->delete(); 

        return redirect('/admin/alat')->with('success', 'Alat berhasil dihapus');
    }

    // ─── Detail Unit (per alat) ───────────────────────────────────────────────

    /** Halaman daftar unit per alat */
    public function detailIndex($alatId)
    {
        $alat  = Alat::with('kategori')->findOrFail($alatId);
        $units = DetailAlat::where('alat_id', $alatId)->orderBy('kode_unit')->get();


        $dipinjam = $units->where('is_dipinjam', true)
                          ->pluck('is_dipinjam', 'kode_unit')
                          ->toArray();

        return view('alat.detail', compact('alat', 'units', 'dipinjam'));
    }

    /** Form edit kondisi satu unit */
    public function detailEdit($unitId)
    {
        $unit = DetailAlat::with('alat')->findOrFail($unitId);
        return view('alat.detail-edit', compact('unit'));
    }

    /** Simpan perubahan kondisi unit */
    public function detailUpdate(Request $request, $unitId)
    {

        $request->validate([
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_sedang,rusak_berat,hilang',
        ]);

        $unit        = DetailAlat::findOrFail($unitId);
        $kondisiLama = $unit->kondisi;

        $unit->update([
            'kondisi' => $request->kondisi,
        ]);

        // Sync stok alat induk
        $alat = Alat::findOrFail($unit->alat_id);
        $alat->syncStok();

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => "Edit kondisi unit {$unit->kode_unit}: {$kondisiLama} → {$request->kondisi}",
            'waktu'     => now(),
        ]);

        return redirect("/admin/alat/{$unit->alat_id}/detail")
            ->with('success', "Kondisi unit {$unit->kode_unit} berhasil diupdate");
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    /**
     * Generate N unit baru untuk alat tertentu.
     * Nomor urut dilanjutkan dari unit yang sudah ada.
     */
    private function generateUnits(Alat $alat, int $jumlah): void
    {
        // Ambil nomor urut terakhir yang sudah ada
        $lastUnit = DetailAlat::where('alat_id', $alat->id)
            ->orderByDesc('id')
            ->first();

        $startNomor = 1;
        if ($lastUnit) {
            // Ekstrak nomor dari kode, format: ALT-XXX-UYY
            $parts      = explode('-U', $lastUnit->kode_unit);
            $startNomor = (int) end($parts) + 1;
        }

        for ($i = 0; $i < $jumlah; $i++) {
            DetailAlat::create([
                'alat_id'   => $alat->id,
                'kode_unit' => DetailAlat::generateKode($alat->id, $startNomor + $i),
                'kondisi'   => 'baik',
            ]);
        }
    }
}