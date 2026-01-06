<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {

        // Validasi input
        $credentials = $request->validate([
            'nik' => ['required', 'string'], // Gunakan validasi yang sesuai untuk NIK
            'password' => ['required']
        ]);

        // Proses login menggunakan guard 'karyawan'
        if (Auth::guard('karyawan')->attempt(['nik' => $credentials['nik'], 'password' => $credentials['password']])) {
            // Login berhasil, redirect ke halaman yang diinginkan
            return redirect()->intended('/karyawan/dashboard')->with('success', 'Anda berhasil login!');
        }
        // Login gagal, redirect kembali dengan pesan error
        return back()->with('error', 'NIK atau password salah!')->withInput();
    }

    public function logoutApp(Request $request)
    {
        // Logout dari guard 'karyawan'
        Auth::guard('karyawan')->logout();

        // Invalidasi sesi yang ada
        $request->session()->invalidate();

        // Regenerasi token sesi untuk keamanan
        $request->session()->regenerateToken();

        // Redirect ke halaman login atau halaman lain setelah logout
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
