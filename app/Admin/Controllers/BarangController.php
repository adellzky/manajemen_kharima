<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Barang;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class BarangController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Barang(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('kode_barang');
            $grid->column('nama_barang');
            $grid->column('kategori');
            $grid->column('stok');
            $grid->column('harga_beli')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('harga_jual')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('satuan')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel()->expand(false);

                $filter->like('kode_barang', 'Kode Barang');
                $filter->like('nama_barang', 'Nama Barang');
                $filter->like('kategori', 'Kategori');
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
        return Show::make($id, new Barang(), function (Show $show) {
            $show->field('id');
            $show->field('kode_barang');
            $show->field('nama_barang');
            $show->field('kategori');
            $show->field('stok');
            $show->field('harga_beli');
            $show->field('harga_jual');
            $show->field('satuan');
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
        return Form::make(new Barang(), function (Form $form) {
            $form->display('id');
            $form->text('kode_barang');
            $form->text('nama_barang');
            $form->text('kategori');
            $form->text('stok');
            $form->text('harga_beli');
            $form->text('harga_jual');
            $form->text('satuan');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}
