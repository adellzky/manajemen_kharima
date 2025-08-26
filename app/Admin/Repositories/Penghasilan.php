<?php

namespace App\Admin\Repositories;

use Dcat\Admin\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class Penghasilan extends EloquentRepository
{
    public function __construct()
    {
        parent::__construct(null); // dummy
    }

    public function newQuery()
    {
        // Subquery gabungan
        $subPemasukan = DB::table('penjualan')
            ->select('tanggal', DB::raw('SUM(total_pembayaran) as total_penjualan'), DB::raw('0 as total_fotocopy'))
            ->groupBy('tanggal')
            ->unionAll(
                DB::table('fotocopy')
                    ->select('tanggal', DB::raw('0 as total_penjualan'), DB::raw('SUM(total_harga) as total_fotocopy'))
                    ->groupBy('tanggal')
            );

        $subPemasukanAgg = DB::table(DB::raw("({$subPemasukan->toSql()}) as p"))
            ->mergeBindings($subPemasukan)
            ->select(
                'tanggal',
                DB::raw('SUM(total_penjualan) as total_penjualan'),
                DB::raw('SUM(total_fotocopy) as total_fotocopy'),
                DB::raw('(SUM(total_penjualan) + SUM(total_fotocopy)) as total_pemasukan')
            )
            ->groupBy('tanggal');

        $subPengeluaran = DB::table('pengeluaran')
            ->select('tanggal', DB::raw('SUM(total) as total_pengeluaran'))
            ->groupBy('tanggal');

        return DB::table(DB::raw("({$subPemasukanAgg->toSql()}) as pm"))
            ->mergeBindings($subPemasukanAgg)
            ->leftJoinSub($subPengeluaran, 'pg', function ($join) {
                $join->on('pg.tanggal', '=', 'pm.tanggal');
            })
            ->select([
                'pm.tanggal',
                'pm.total_pemasukan',
                DB::raw('COALESCE(pg.total_pengeluaran,0) as total_pengeluaran'),
                DB::raw('(pm.total_pemasukan - COALESCE(pg.total_pengeluaran,0)) as laba'),
            ]);
    }
}
