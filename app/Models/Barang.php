<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_barang', 'nama_barang', 'kategori', 'stok',
        'harga_beli', 'harga_jual', 'satuan'
    ];

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'id_barang');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'barang_id');
    }


}
