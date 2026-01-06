<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Karyawan extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'karyawan';

    protected $primaryKey = 'nik';

    protected $fillable = [
        'foto',
        'nik',
        'nama_lenkap',
        'jabatan',
        'no_hp',
        'password',
    ];

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'nik_id', 'nik');
    }
    public function pengajuan_izin()
    {
        return $this->hasMany(Presensi::class, 'karyawan_id', 'nik');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
