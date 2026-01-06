<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OnlyKaryawan
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah pengguna sudah login melalui guard 'karyawan'
        if (Auth::guard('karyawan')->check()) {
            return $next($request); // Izinkan akses
        }

        // Jika bukan karyawan yang login, arahkan kembali ke halaman login karyawan
        return redirect('/')->withErrors([
            'nik' => 'Akses hanya untuk karyawan.',
        ]);
    }
}
