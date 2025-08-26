<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Penghasilan extends Model
{
    protected $table = 'penghasilan_dummy'; // dummy aja, biar tidak error
    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'total_penjualan',
        'total_fotocopy',
        'total_pemasukan',
        'total_pengeluaran',
        'laba',
    ];

    public static function getLaporan()
    {
        return DB::table('penjualan')
            ->select(
                DB::raw('DATE(penjualan.tanggal_penjualan) as tanggal'),
                DB::raw('SUM(penjualan.total_pembayaran) as total_penjualan'),

                // subquery fotocopy
                DB::raw('(
                    SELECT COALESCE(SUM(fotocopy.total_harga),0)
                    FROM fotocopy
                    WHERE DATE(fotocopy.tanggal) = DATE(penjualan.tanggal_penjualan)
                ) as total_fotocopy'),

                // total pemasukan (penjualan + fotocopy)
                DB::raw('(
                    SUM(penjualan.total_pembayaran) +
                    (SELECT COALESCE(SUM(fotocopy.total_harga),0)
                     FROM fotocopy
                     WHERE DATE(fotocopy.tanggal) = DATE(penjualan.tanggal_penjualan))
                ) as total_pemasukan'),

                // total pengeluaran
                DB::raw('(
                    SELECT COALESCE(SUM(pengeluaran.total),0)
                    FROM pengeluaran
                    WHERE DATE(pengeluaran.tanggal) = DATE(penjualan.tanggal_penjualan)
                ) as total_pengeluaran'),

                // laba = pemasukan - pengeluaran
                DB::raw('(
                    (SUM(penjualan.total_pembayaran) +
                     (SELECT COALESCE(SUM(fotocopy.total_harga),0)
                      FROM fotocopy
                      WHERE DATE(fotocopy.tanggal) = DATE(penjualan.tanggal_penjualan))
                    )
                    -
                    (SELECT COALESCE(SUM(pengeluaran.total),0)
                     FROM pengeluaran
                     WHERE DATE(pengeluaran.tanggal) = DATE(penjualan.tanggal_penjualan))
                ) as laba')
            )
            ->groupBy(DB::raw('DATE(penjualan.tanggal_penjualan)'))
            ->orderBy('tanggal', 'asc')
            ->get();
    }
}
