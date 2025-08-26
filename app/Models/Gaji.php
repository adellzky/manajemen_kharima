<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gaji';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_karyawan', 'periode', 'gaji_pokok', 'bonus', 'potongan', 'total_gaji'
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_gaji');
    }
}
