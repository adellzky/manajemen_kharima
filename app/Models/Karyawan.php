<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama', 'username', 'password', 'alamat', 'no_telp', 'tanggal_masuk'
    ];

    public function absen()
    {
        return $this->hasMany(Absen::class, 'id_karyawan');
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class, 'id_karyawan');
    }
}
