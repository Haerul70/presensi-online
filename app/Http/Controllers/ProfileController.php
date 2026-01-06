<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function viewProfile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = Karyawan::where('nik', $nik)->first();
        return view('profile.edit-profile', compact('karyawan'));
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('karyawan')->user();

        // Validasi input
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // maksimal 2MB
            'nama_lengkap' => 'required|string',
            'no_hp' => 'required|string',
            'password' => 'nullable|string|confirmed',
        ]);

        // Ambil data karyawan berdasarkan NIK
        $karyawan = Karyawan::where('nik', $user->nik)->firstOrFail();

        if (!$karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Update data
        $karyawan->nama_lengkap = $request->nama_lengkap;
        $karyawan->no_hp = $request->no_hp;

        // Handle upload foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($karyawan->foto && Storage::exists('uploads/profile/' . $karyawan->foto)) {
                Storage::delete('uploads/profile/' . $karyawan->foto);
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $fileName = $karyawan->nik . '-' . now()->format('YmdHis') . '.' . $extension;

            // Simpan ke storage
            $path = $file->storeAs('uploads/profile', $fileName);

            // Simpan nama file ke database
            $karyawan->foto = $fileName;
        }

        $passwordUpdated = false;

        // Update password jika diisi
        if ($request->filled('password')) {
            $karyawan->password = bcrypt($request->password);
            $passwordUpdated = true;
        }

        $karyawan->save();

        // Jika password diupdate, logout dan redirect ke login
        if ($passwordUpdated) {
            Auth::guard('karyawan')->logout();
            return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
