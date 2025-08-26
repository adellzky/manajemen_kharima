<?php

namespace App\Models;

use Dcat\Admin\Models\Administrator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fotocopy extends Model
{
    use HasFactory;

    protected $table = 'fotocopy';
    protected $primaryKey = 'id';
    protected $fillable = ['admin_user_id', 'kategori', 'banyak', 'harga_satuan', 'total_harga', 'tanggal', 'metode_pembayaran'];

    public function adminUser()
    {
        return $this->belongsTo(Administrator::class, 'admin_user_id');
    }
}
