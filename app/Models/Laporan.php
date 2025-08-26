<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_masuk', 'id_gaji', 'id_hutang', 'id_keluar',
        'jenis_laporan', 'periode', 'tanggal_dibuat', 'keterangan'
    ];

    public function gaji()
    {
        return $this->belongsTo(Gaji::class, 'id_gaji');
    }

    public function hutang()
    {
        return $this->belongsTo(Hutang::class, 'id_hutang');
    }

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }


}
