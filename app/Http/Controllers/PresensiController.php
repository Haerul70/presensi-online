<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use Illuminate\Http\Request;
use App\Models\PengajuanIzin;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    // Menampilkan form untuk membuat presensi (absen masuk/pulang)
    public function createPresensi()
    {
        // Ambil NIK karyawan yang sedang login
        $nik = Auth::guard('karyawan')->user()->nik;

        // Ambil tanggal hari ini dalam format YYYY-MM-DD
        $today = now()->toDateString();

        // Cek apakah sudah ada presensi untuk hari ini
        $presensiHariIni = DB::table('presensi')
            ->where('nik_id', $nik)            // Filter berdasarkan NIK karyawan
            ->where('tgl_presensi', $today)    // Filter berdasarkan tanggal hari ini
            ->first();                         // Ambil satu data (pertama)

        // True jika sudah ada jam masuk
        $sudahAbsenMasuk = $presensiHariIni && $presensiHariIni->jam_masuk !== null;
        // True jika sudah ada jam pulang
        $sudahAbsenPulang = $presensiHariIni && $presensiHariIni->jam_keluar !== null;

        // Kirim data ke view create-presensi
        return view('presensi.create-presensi', compact('sudahAbsenMasuk', 'sudahAbsenPulang'));
    }

    // Menyimpan data presensi masuk/pulang
    public function storeData(Request $request)
    {
        try {
            // Ambil NIK user yang login
            $nik = Auth::guard('karyawan')->user()->nik;
            // Tanggal hari ini
            $tgl_presensi = now()->toDateString();
            // Jam sekarang
            $jam = now()->format('H:i:s');

            // Lokasi dan foto dari request
            $lokasi = $request->lokasi;
            $image = $request->foto;

            // Validasi format base64 dari gambar
            if (strpos($image, ',') !== false) { // Jika string base64 valid
                $image_parts = explode(',', $image); // Pisahkan metadata dan data gambar
                $image_base64 = base64_decode($image_parts[1]); // Decode ke binary
            } else {
                return response()->json(['error' => 'Format gambar tidak valid'], 400);
            }

            // Cek apakah user sudah presensi di hari ini
            $presensiHariIni = DB::table('presensi')
                ->where('nik_id', $nik)
                ->where('tgl_presensi', $tgl_presensi)
                ->first();

            // Tentukan jenis absen: masuk jika belum ada, pulang jika sudah ada
            $ket = !$presensiHariIni ? 'masuk' : 'pulang';

            // Buat nama file unik: NIK-Tanggal-Keterangan.png
            $fileName = $nik . '-' . $tgl_presensi . '-' . $ket . '.png';

            // Path penyimpanan file
            $file = 'uploads/absensi/' . $fileName;

            // Simpan file ke storage Laravel
            Storage::put($file, $image_base64);

            // Jika belum ada presensi (absen masuk)
            if (!$presensiHariIni) {
                $shift = $request->shift;
                // Validasi shift (hanya pagi atau siang)
                if (!in_array($shift, ['pagi', 'siang'])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Shift tidak valid!',
                    ]);
                }

                // Simpan data absen masuk
                DB::table('presensi')->insert([
                    'nik_id' => $nik,
                    'tgl_presensi' => $tgl_presensi,
                    'jam_masuk' => $jam,
                    'foto_in' => $fileName,
                    'lokasi_in' => $lokasi,
                    'shift' => $shift,
                ]);
            }
            // Jika sudah masuk tapi belum pulang → absen pulang
            elseif (!$presensiHariIni->jam_keluar) {
                $jamMasuk = \Carbon\Carbon::parse($presensiHariIni->jam_masuk);
                $jamKeluar = \Carbon\Carbon::parse($jam);

                // Validasi: jam pulang harus setelah jam masuk & di hari yang sama
                if ($jamKeluar->lessThan($jamMasuk) || $jamKeluar->toDateString() !== $tgl_presensi) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Absen pulang tidak valid atau melebihi hari.',
                    ]);
                }

                // Hitung total jam kerja (menit → jam)
                $totalJamKerja = $jamMasuk->diffInMinutes($jamKeluar) / 60;

                // Update data presensi dengan jam pulang
                DB::table('presensi')
                    ->where('nik_id', $nik)
                    ->where('tgl_presensi', $tgl_presensi)
                    ->update([
                        'jam_keluar' => $jam,
                        'foto_out' => $fileName,
                        'lokasi_out' => $lokasi,
                        'total_jam_kerja' => $totalJamKerja,
                    ]);
            }
            // Jika sudah absen masuk & pulang
            else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kamu sudah absen masuk & pulang hari ini.',
                ]);
            }

            // Jika berhasil
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Tangani error dan kirim pesan ke client
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Menampilkan halaman history presensi (data diambil via AJAX)
    public function historyPresensi()
    {
        return view('presensi.history');
    }

    // Mengambil data history presensi berdasarkan bulan & tahun
    public function getHistoryData(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $nik = Auth::guard('karyawan')->user()->nik;

        $history = Presensi::where('nik_id', $nik)
            ->whereMonth('tgl_presensi', $bulan)
            ->whereYear('tgl_presensi', $tahun)
            ->orderBy('tgl_presensi', 'desc')
            ->get()
            ->map(function ($item) {
                // Jika total jam kerja belum dihitung
                if (!$item->total_jam_kerja && $item->jam_masuk && $item->jam_keluar) {
                    $jamMasuk = \Carbon\Carbon::createFromFormat('H:i:s', $item->jam_masuk);
                    $jamKeluar = \Carbon\Carbon::createFromFormat('H:i:s', $item->jam_keluar);
                    $item->total_jam_kerja = $jamKeluar->diffInHours($jamMasuk, true);
                }
                return $item;
            });

        return response()->json([
            'data' => $history
        ]);
    }

    // Menampilkan daftar izin presensi karyawan
    public function izinPresensi()
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $dataIzin = PengajuanIzin::where('karyawan_id', $nik)
            ->orderBy('tgl_awal_izin', 'desc')
            ->get()
            ->map(function ($item) {
                // Buat URL file bukti izin
                $item->file_url = asset('storage/' . $item->bukti_file);
                return $item;
            });

        return view('presensi.pengajuan-izin', compact('dataIzin'));
    }

    // Mengirim data pengajuan izin ke database
    public function postPengajuanIzin(Request $request)
    {
        $user = Auth::guard('karyawan')->user();

        // Validasi inputan form
        $request->validate([
            'tgl_awal_izin' => 'required|date',
            'tgl_akhir_izin' => 'nullable|date|after_or_equal:tgl_awal_izin',
            'jenis_izin' => 'required|in:izin,sakit,cuti',
            'keterangan' => 'required_if:jenis_izin,izin,cuti|nullable|string|max:500',
            'bukti_file' => 'required_if:jenis_izin,sakit|file|mimes:pdf,png,jpg,jpeg|max:2048'
        ]);

        try {
            $filePath = null;

            // Jika ada file bukti
            if ($request->hasFile('bukti_file')) {
                $file = $request->file('bukti_file');

                // Nama file unik: bukti_izin_NIK_timestamp.ext
                $fileName = 'bukti_izin_' . $user->nik . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Simpan file ke folder uploads/bukti_izin
                $filePath = $file->storeAs('uploads/bukti_izin', $fileName, 'public');
            }

            // Simpan pengajuan izin ke database
            PengajuanIzin::create([
                'karyawan_id' => $user->nik,
                'tgl_awal_izin' => $request->tgl_awal_izin,
                'tgl_akhir_izin' => $request->tgl_akhir_izin ?? $request->tgl_awal_izin,
                'jenis_izin' => $request->jenis_izin,
                'keterangan' => $request->keterangan,
                'status' => 'menunggu',
                'bukti_file' => $filePath
            ]);

            return redirect()->back()->with('success', 'Pengajuan berhasil dikirim');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: Pengajuan Izin Gagal!' . $e->getMessage());
        }
    }
}
