<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Pembayaran;
use App\Models\Pelanggan;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PembayaranController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(Pembayaran::with(['pelanggan']), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('pelanggan.nama_pelanggan', 'Pelanggan');
            $grid->column('jumlah_bayar')->display(fn($val) => "Rp " . number_format($val,0,',','.'));
            $grid->column('tanggal_bayar');
            $grid->column('metode')->label([
                'Cash' => 'success',
                'Qris' => 'primary',
                'Transfer' => 'info',
            ]);
            $grid->column('keterangan')->limit(30);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->like('pelanggan.nama_pelanggan', 'Pelanggan');
                $filter->equal('metode')->select([
                    'Cash' => 'Cash',
                    'Qris' => 'QRIS',
                    'Transfer' => 'Transfer',
                ]);
                $filter->between('tanggal_bayar')->date();
            });
        });
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     *
     * @return Show
     */
    protected function detail($id)
    {
        return Show::make($id, Pembayaran::with(['pelanggan']), function (Show $show) {
            $show->field('id');
            $show->field('pelanggan.nama_pelanggan', 'Pelanggan');
            $show->field('jumlah_bayar', 'Jumlah Bayar')->as(fn($val) => "Rp " . number_format($val,0,',','.'));
            $show->field('tanggal_bayar');
            $show->field('metode');
            $show->field('keterangan');
            $show->field('created_at');
            $show->field('updated_at');
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new Pembayaran(), function (Form $form) {
            $form->display('id');
            $form->select('pelanggan_id','Pelanggan')
                ->options(Pelanggan::pluck('nama_pelanggan','id'))
                ->required();

            $form->currency('jumlah_bayar', 'Jumlah Bayar')
                ->symbol('Rp')   
                ->required();

            $form->date('tanggal_bayar','Tanggal Bayar')->default(now())->required();

            $form->radio('metode','Metode Pembayaran')
                ->options([
                    'Cash' => 'Cash',
                    'Qris' => 'QRIS',
                    'Transfer' => 'Transfer',
                ])
                ->required();

            $form->textarea('keterangan')->rows(2);
        });
    }
}
