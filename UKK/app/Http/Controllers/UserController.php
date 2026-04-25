<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'required'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menambahkan user: ' . $request->name,
            'waktu'     => now()
        ]);

        return redirect('/admin/user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role
        ]);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Mengupdate user: ' . $request->name,
            'waktu'     => now()
        ]);

        return redirect('/admin/user')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        LogAktivitas::create([
            'user_id'   => session('id'),
            'aktivitas' => 'Menghapus user: ' . $user->name,
            'waktu'     => now()
        ]);

        $user->delete();

        return redirect('/admin/user')->with('success', 'User berhasil dihapus');
    }
}