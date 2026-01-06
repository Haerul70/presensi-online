<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'nik_id',
        'tgl_presensi',
        'jam_masuk',
        'jam_keluar',
        'total_jam_kerja',
        'foto_in',
        'foto_out',
        'lokasi_in',
        'lokasi_out',
        'shift'
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'nik_id', 'nik');
    }
}
