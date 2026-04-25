<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Jika belum login
        if (!session('role')) {
            return redirect('/');
        }

        // Jika role tidak sesuai
        if (session('role') != $role) {
            return redirect('/' . session('role'));
        }

        return $next($request);
    }
    
}