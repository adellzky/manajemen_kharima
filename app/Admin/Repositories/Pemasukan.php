<?php

namespace App\Admin\Repositories;

use Dcat\Admin\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class Pemasukan extends EloquentRepository
{
    public function __construct()
    {
        parent::__construct(null); // Tidak terikat ke model spesifik
    }

    public function newQuery()
    {
        // Query gabungan penjualan dan fotocopy
        $penjualan = DB::table('penjualan')
            ->select(
                DB::raw('DATE(tanggal_penjualan) as tanggal'),
                DB::raw('SUM(total_pembayaran) as total_penjualan'),
                DB::raw('0 as total_fotocopy'),
                DB::raw('SUM(total_pembayaran) as total_pemasukan')
            )
            ->groupBy(DB::raw('DATE(tanggal_penjualan)'));

        $fotocopy = DB::table('fotocopy')
            ->select(
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('0 as total_penjualan'),
                DB::raw('SUM(total_harga) as total_fotocopy'),
                DB::raw('SUM(total_harga) as total_pemasukan')
            )
            ->groupBy(DB::raw('DATE(tanggal)'));

        $union = $penjualan->unionAll($fotocopy);

        return DB::query()
            ->fromSub($union, 'u')
            ->select(
                'tanggal',
                DB::raw('SUM(total_penjualan) as total_penjualan'),
                DB::raw('SUM(total_fotocopy) as total_fotocopy'),
                DB::raw('SUM(total_pemasukan) as total_pemasukan')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc');
    }
}
