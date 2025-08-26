<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pemasukan';
    protected $fillable = [
        'tanggal',
        'total_penjualan',
        'total_fotocopy',
        'total_pemasukan',
    ];

    public static function getMonthlySummary()
{
    return static::selectRaw('DATE_FORMAT(tanggal, "%Y-%m") as bulan, SUM(total_pemasukan) as total')
        ->groupBy('bulan')
        ->orderBy('bulan', 'desc')
        ->get();
}

}
