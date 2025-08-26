<?php

namespace App\Admin\Controllers;

use App\Models\Pelanggan;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Support\Facades\DB;

class RekapHutangController extends AdminController
{
    protected function grid()
    {
        // Query untuk rekap per pelanggan
        $query = Pelanggan::query()
            ->select('pelanggan.id', 'pelanggan.nama_pelanggan',
                DB::raw('(SELECT COALESCE(SUM(total_bayar),0) FROM hutang WHERE hutang.id_pelanggan = pelanggan.id) as total_hutang'),
                DB::raw('(SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran WHERE pembayaran.pelanggan_id = pelanggan.id) as total_bayar'),
                DB::raw('
                    (SELECT COALESCE(SUM(total_bayar),0) FROM hutang WHERE hutang.id_pelanggan = pelanggan.id)
                    -
                    (SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran WHERE pembayaran.pelanggan_id = pelanggan.id)
                    as sisa_hutang
                ')
            );

        return Grid::make($query, function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('nama_pelanggan', 'Pelanggan');
            $grid->column('total_hutang', 'Total Hutang')
                ->display(fn($val) => 'Rp ' . number_format($val, 0, ',', '.'))
                ->sortable();
            $grid->column('total_bayar', 'Total Pembayaran')
                ->display(fn($val) => 'Rp ' . number_format($val, 0, ',', '.'))
                ->sortable();
            $grid->column('sisa_hutang', 'Sisa Hutang')
                ->display(function ($val) {
                    return $val <= 0
                        ? "<span class='badge badge-success'>Lunas</span>"
                        : 'Rp ' . number_format($val, 0, ',', '.');
                })
                ->sortable();

            // Filter pencarian
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->like('nama_pelanggan', 'Pelanggan');
            });

            $grid->model()->orderBy('id', 'asc');
        });
    }
}
