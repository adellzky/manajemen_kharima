<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Pembelian;
use App\Models\Barang; // pastikan model Barang ada
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PembelianController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Pembelian(['barang']), function (Grid $grid) {
            $grid->column('id')->sortable();

            // tampilkan nama_barang dari relasi
            $grid->column('barang.nama_barang', 'Nama Barang');

            $grid->column('tanggal_masuk');
            $grid->column('jumlah');
            $grid->column('supplier');
            $grid->column('keterangan');

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->between('tanggal_masuk', 'Tanggal Masuk')->datetime();
                $filter->like('barang.nama_barang', 'Nama Barang');
                $filter->like('supplier', 'Supplier');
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
        return Show::make($id, new Pembelian(['barang']), function (Show $show) {
            $show->field('id');
            $show->field('barang.nama_barang', 'Nama Barang');
            $show->field('tanggal_masuk');
            $show->field('jumlah');
            $show->field('supplier');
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
        return Form::make(new Pembelian(), function (Form $form) {
            $form->display('id');

            // pilih barang
            $form->select('id_barang', 'Barang')
                ->options(Barang::all()->pluck('nama_barang', 'id'))
                ->required();

            // tanggal pakai date
            $form->date('tanggal_masuk', 'Tanggal Masuk')->required();

            $form->number('jumlah', 'Jumlah')->min(1)->required();
            $form->text('supplier', 'Supplier');
            $form->textarea('keterangan', 'Keterangan');

            $form->display('created_at');
            $form->display('updated_at');

            // === Event setelah data disimpan ===
            $form->saved(function (Form $form, $result) {
                if ($result) {
                    $barang = Barang::find($form->id_barang);
                    if ($barang) {
                        $barang->stok = $barang->stok + $form->jumlah;
                        $barang->save();
                    }
                }
            });
        });
    }

}
