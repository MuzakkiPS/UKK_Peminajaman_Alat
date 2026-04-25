<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\LogAktivitas;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menambahkan kategori: ' . $request->nama_kategori,
            'waktu'     => now()
        ]);

        return redirect('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Mengupdate kategori: ' . $request->nama_kategori,
            'waktu'     => now()
        ]);

        return redirect('/admin/kategori')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus kategori: ' . $kategori->nama_kategori,
            'waktu'     => now()
        ]);

        $kategori->delete();

        return redirect('/admin/kategori')->with('success', 'Kategori berhasil dihapus');
    }
}
