<?php

namespace App\Admin\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PenghasilanController extends AdminController
{
    protected function grid()
    {
        return Grid::make(new Pemasukan(), function (Grid $grid) {
            $grid->model()
                ->select(
                    'tanggal',
                    DB::raw('SUM(total_pemasukan) as total_pemasukan')
                )
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'desc');

            $grid->column('tanggal', 'Tanggal')->sortable();

            $grid->column('total_pemasukan', 'Total Pemasukan')->display(function ($val) {
                return number_format($val, 0, ',', '.');
            });

            $grid->column('total_pengeluaran', 'Total Pengeluaran')->display(function () {
                $pengeluaran = Pengeluaran::where('tanggal', $this->tanggal)->sum('total');
                return number_format($pengeluaran, 0, ',', '.');
            });

            $grid->column('laba', 'Laba')->display(function () {
                $pemasukan = $this->total_pemasukan;
                $pengeluaran = Pengeluaran::where('tanggal', $this->tanggal)->sum('total');
                return '<strong>' . number_format($pemasukan - $pengeluaran, 0, ',', '.') . '</strong>';
            });

            // Filter Tanggal
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->between('tanggal', 'Tanggal')->date();
            });

            // Tombol Export PDF dengan parameter filter
            $grid->tools(function (Grid\Tools $tools) {
                $query = request()->all(); // Ambil semua parameter filter aktif
                $url = admin_url('penghasilan/export-pdf?' . http_build_query($query));

                $tools->append('<a href="' . $url . '" target="_blank" class="btn btn-primary" style="margin-right:10px">
                    <i class="fa fa-file-pdf-o"></i> Export PDF
                </a>');
            });

            $grid->disableCreateButton();
            $grid->disableDeleteButton();
            $grid->disableEditButton();
        });
    }

    // Method Export PDF
    public function exportPdf(Request $request)
    {
        // Ambil filter tanggal dari request
        $tanggal = $request->input('tanggal', []);
        $start = $tanggal['start'] ?? null;
        $end   = $tanggal['end'] ?? null;

        // --- Query Pemasukan (group by tanggal) ---
        $queryPemasukan = Pemasukan::select(
            'tanggal',
            DB::raw('SUM(total_pemasukan) as total_pemasukan')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc');

        if ($start && $end) {
            $queryPemasukan->whereBetween('tanggal', [$start, $end]);
        }

        $pemasukanData = $queryPemasukan->get();

        // --- Query Pengeluaran (group by tanggal) ---
        $queryPengeluaran = Pengeluaran::select(
            'tanggal',
            DB::raw('SUM(total) as total_pengeluaran')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc');

        if ($start && $end) {
            $queryPengeluaran->whereBetween('tanggal', [$start, $end]);
        }

        $pengeluaranData = $queryPengeluaran->get();

        // Hitung total keseluruhan
        $totalPemasukan   = $pemasukanData->sum('total_pemasukan');
        $totalPengeluaran = $pengeluaranData->sum('total_pengeluaran');
        $laba             = $totalPemasukan - $totalPengeluaran;

        // Generate PDF
        $pdf = Pdf::loadView('pdf.penghasilan', [
            'pemasukanData'    => $pemasukanData,
            'pengeluaranData'  => $pengeluaranData,
            'totalPemasukan'   => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'laba'             => $laba,
            'start'            => $start,
            'end'              => $end,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_penghasilan.pdf');
    }

}
