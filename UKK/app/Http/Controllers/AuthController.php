<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginProses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('id', $user->id);
            Session::put('role', $user->role);
            Session::put('name', $user->name);

            if ($user->role == 'admin') {
                return redirect('/admin/');
            } elseif ($user->role == 'petugas') {
                return redirect('/petugas/');
            } else {
                return redirect('/peminjam/');
            }
        }

        return back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}
