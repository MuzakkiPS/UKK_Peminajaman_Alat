<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denda;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;

class DendaController extends Controller
{
    // ================= ADMIN =================

    public function index()
    {
        $dendas = Denda::all();
        return view('denda.index', compact('dendas'));
    }

    public function create()
    {
        return view('denda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'nominal'       => 'required|integer',
            'berlaku_mulai' => 'required|date'
        ]);

        if ($request->has('is_aktif')) {
            Denda::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        Denda::create([
            'nama'          => $request->nama,
            'nominal'       => $request->nominal,
            'berlaku_mulai' => $request->berlaku_mulai,
            'is_aktif'      => $request->has('is_aktif'),
            'keterangan'    => $request->keterangan
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menambahkan tarif denda baru: ' . $request->nama,
            'waktu'     => now()
        ]);

        return redirect('/admin/denda')->with('success', 'Tarif denda berhasil ditambahkan');
    }

    public function edit($id)
    {
        $denda = Denda::findOrFail($id);
        return view('denda.edit', compact('denda'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => 'required',
            'nominal'       => 'required|integer',
            'berlaku_mulai' => 'required|date'
        ]);

        $denda = Denda::findOrFail($id);

        if ($request->has('is_aktif')) {
            Denda::where('id', '!=', $id)
                ->where('is_aktif', true)
                ->update(['is_aktif' => false]);
        }

        $denda->update([
            'nama'          => $request->nama,
            'nominal'       => $request->nominal,
            'berlaku_mulai' => $request->berlaku_mulai,
            'is_aktif'      => $request->has('is_aktif'),
            'keterangan'    => $request->keterangan
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Mengupdate tarif denda: ' . $request->nama,
            'waktu'     => now()
        ]);

        return redirect('/admin/denda')->with('success', 'Tarif denda berhasil diupdate');
    }

    public function destroy($id)
    {
        $denda = Denda::findOrFail($id);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus tarif denda: ' . $denda->nama,
            'waktu'     => now()
        ]);

        $denda->delete();

        return redirect('/admin/denda')->with('success', 'Tarif denda berhasil dihapus');
    }

    // ================= PETUGAS =================

    public function petugasIndex()
    {
        $data = Pengembalian::with(['peminjaman.user', 'peminjaman.detail.alat'])
            ->where('denda', '>', 0)
            ->get();

        return view('denda.petugas', compact('data'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode' => 'required|in:uang,barang'
        ]);

        $pengembalian = Pengembalian::findOrFail($id);

        $pengembalian->update([
            'status_bayar'        => 'sudah',
            'metode_pengembalian' => $request->metode
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Pelunasan denda ID ' . $id . ' dengan metode ' . $request->metode,
            'waktu'     => now()
        ]);

        return back()->with('success', 'Denda berhasil dilunasi');
    }

    // ================= PEMINJAM =================

    public function peminjamIndex()
    {
        $userId = session('id');

     
        $dendas = Pengembalian::with(['peminjaman.detail.alat', 'peminjaman.user'])
            ->whereHas('peminjaman', fn ($q) => $q->where('user_id', $userId))
            ->where('denda', '>', 0)
            ->orderByDesc('created_at')
            ->get();

        $adaDendaBelumLunas = $dendas->where('status_bayar', 'belum')->isNotEmpty();

        return view('peminjam.denda', compact('dendas', 'adaDendaBelumLunas'));
    }
}