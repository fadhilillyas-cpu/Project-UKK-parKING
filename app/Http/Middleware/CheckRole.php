<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah user sudah login dan role-nya sesuai dengan yang diizinkan
        if (Auth::check() && in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        // Jika tidak sesuai, kembalikan ke halaman login dengan pesan error
        return redirect('/')->with('error', 'Akses ditolak! Anda tidak memiliki izin ke halaman tersebut.');
    }
}