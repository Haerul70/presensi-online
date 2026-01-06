<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\PengajuanIzin;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('karyawan')->user();
        $fotoProfile = $user->foto;
        $nik = $user->nik;
        $toDay = now()->toDateString();

        // Presensi hari ini (untuk bagian atas)
        $presensiToDay = Presensi::where('nik_id', $nik)
            ->where('tgl_presensi', $toDay)
            ->first();

        // Presensi bulan ini
        $now = Carbon::now();
        $presensiBulanIni = Presensi::where('nik_id', $nik)
            ->whereMonth('tgl_presensi', $now->month)
            ->whereYear('tgl_presensi', $now->year)
            ->orderBy('tgl_presensi', 'desc')
            ->get();

        $leaderboardHariIni = Presensi::with('karyawan') // pastikan ada relasi ke karyawan
            ->whereDate('tgl_presensi', $toDay)
            ->whereNotNull('jam_masuk')
            ->orderBy('jam_masuk', 'asc')
            ->take(10) // kalau ingin top 5, bisa disesuaikan
            ->get();

        $jumlahHadir = $presensiBulanIni->whereNotNull('jam_masuk')->count();

        // Hitung jumlah telat
        $jumlahTelat = $presensiBulanIni->filter(function ($item) {
            if (!$item->jam_masuk || !$item->shift) return false;

            $jamMasuk = \Carbon\Carbon::parse($item->jam_masuk);

            if ($item->shift === 'pagi') {
                return $jamMasuk->gt(\Carbon\Carbon::createFromTime(10, 0, 0));
            } elseif ($item->shift === 'siang') {
                return $jamMasuk->gt(\Carbon\Carbon::createFromTime(13, 0, 0));
            }

            return false;
        })->count();

        // Hitung jumlah sakit hanya bulan ini
        $jumlahSakit = PengajuanIzin::where('jenis_izin', 'sakit')
        ->whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->count();

        // Hitung jumlah Izin/Cuti hanya bulan ini
        $jumlahIzin = PengajuanIzin::whereIn('jenis_izin', ['izin', 'cuti'])
        ->whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->count();

        return view('karyawan.dashboard', compact(
            'fotoProfile',
            'presensiToDay',
            'presensiBulanIni',
            'leaderboardHariIni',
            'jumlahHadir',
            'jumlahTelat',
            'jumlahSakit',
            'jumlahIzin'
        ));
    }
}
