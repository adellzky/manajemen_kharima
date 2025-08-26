<?php

namespace App\Admin\Controllers;

use App\Models\Pemasukan;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PemasukanController extends AdminController
{
    protected function grid()
    {
        return Grid::make(new Pemasukan(), function (Grid $grid) {
            $grid->model()->orderBy('tanggal', 'desc');

            $grid->column('tanggal', 'Tanggal')->sortable();
            $grid->column('total_penjualan', 'Total Penjualan')->display(function ($val) {
                return number_format($val, 0, ',', '.');
            });
            $grid->column('total_fotocopy', 'Total Fotocopy')->display(function ($val) {
                return number_format($val, 0, ',', '.');
            });
            $grid->column('total_pemasukan', 'Total Pemasukan')->display(function ($val) {
                return '<strong>' . number_format($val, 0, ',', '.') . '</strong>';
            });

            // Filter tanggal
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->between('tanggal', 'Tanggal')->date();
            });

            $grid->tools(function (Grid\Tools $tools) {
                $query = request()->all();
                $url = admin_url('pemasukan/export-pdf?'.http_build_query($query));

                $tools->append('<a href="'.$url.'" target="_blank" class="btn btn-primary" style="margin-right:10px">
                    <i class="fa fa-file-pdf-o"></i> Export PDF
                </a>');
            });


            $grid->disableCreateButton();
            $grid->disableDeleteButton();
            $grid->disableEditButton();
        });
    }

    public function exportPdf(Request $request)
    {
        // Ambil parameter sesuai filter Dcat Admin
        $tanggal = $request->input('tanggal', []);

        $start = $tanggal['start'] ?? null;
        $end   = $tanggal['end'] ?? null;

        // Query data sesuai filter tanggal
        $query = Pemasukan::query();

        if ($start && $end) {
            $query->whereBetween('tanggal', [$start, $end]);
        }

        $data = $query->orderBy('tanggal', 'asc')->get();

        // Hitung total semua pemasukan
        $total_semua = $data->sum('total_pemasukan');

        // Generate PDF
        $pdf = Pdf::loadView('pdf.pemasukan', [
            'data' => $data,
            'tanggal_filter' => [$start, $end],
            'total_semua' => $total_semua,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_pemasukan.pdf');
    }
}
