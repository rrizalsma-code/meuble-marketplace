<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     * Memastikan hanya user (bukan admin) yang bisa mengakses
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Session::has('id_pengguna')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah user adalah admin, jika ya redirect ke dashboard admin
        if (Session::has('role') && Session::get('role') === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Admin tidak dapat mengakses halaman ini');
        }

        return $next($request);
    }
}

