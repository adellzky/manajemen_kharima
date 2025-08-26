<?php

namespace App\Admin\Controllers;

use App\Models\Pengeluaran;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PengeluaranController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(Pengeluaran::query(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('kategori')->label();
            $grid->column('deskripsi');
            $grid->column('jumlah');
            $grid->column('harga')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('total')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });

            // ✅ perbaikan format tanggal
            $grid->column('tanggal')->display(function ($val) {
                return \Carbon\Carbon::parse($val)->format('d-m-Y');
            });

            // Filter
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->like('kategori', 'Kategori');
                $filter->like('deskripsi', 'Deskripsi');
                $filter->between('tanggal')->date();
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
        return Show::make($id, new Pengeluaran(), function (Show $show) {
            $show->field('id');
            $show->field('kategori');
            $show->field('deskripsi');
            $show->field('jumlah');
            $show->field('harga');
            $show->field('total');
            $show->field('tanggal');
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
        return Form::make(Pengeluaran::query(), function (Form $form) {
            $form->display('id');
            $form->text('kategori')->required();
            $form->textarea('deskripsi');
            $form->number('jumlah')->default(1)->required();
            $form->number('harga')->required()->help('Masukkan angka tanpa titik/koma');

            // Hitung otomatis total
            $form->number('total')
                ->readonly()
                ->saving(function ($value) use ($form) {
                    $jumlah = (int) $form->input('jumlah') ?? 0;
                    $harga  = (int) $form->input('harga') ?? 0;

                    return $jumlah * $harga;
                });

            $form->date('tanggal')->default(now());
        });
    }

}
