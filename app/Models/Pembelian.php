<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_barang', 'tanggal_pembelian', 'jumlah', 'supplier', 'keterangan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_pembelian');
    }
}
