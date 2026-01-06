<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanIzin extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_izin';

    protected $fillable = [
        'karyawan_id',
        'tgl_awal_izin',
        'tgl_akhir_izin',
        'jenis_izin',
        'keterangan',
        'status_persetujuan',
        'bukti_file',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'nik');
    }
}
