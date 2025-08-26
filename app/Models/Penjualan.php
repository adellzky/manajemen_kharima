<?php

namespace App\Models;

use Dcat\Admin\Models\Administrator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'admin_user_id', 'barang_id', 'tanggal', 'jumlah', 'total_pembayaran', 'metode_pembayaran'
    ];

    public function adminUser()
    {
        return $this->belongsTo(Administrator::class, 'admin_user_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

}
