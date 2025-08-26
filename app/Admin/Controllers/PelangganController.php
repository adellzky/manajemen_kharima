<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Pelanggan;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PelangganController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Pelanggan(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('nama_pelanggan');
            $grid->column('no_telp');
            $grid->column('keterangan');

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->equal('id');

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
        return Show::make($id, new Pelanggan(), function (Show $show) {
            $show->field('id');
            $show->field('nama_pelanggan');
            $show->field('no_telp');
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
        return Form::make(new Pelanggan(), function (Form $form) {
            $form->display('id');
            $form->text('nama_pelanggan');
            $form->text('no_telp');
            $form->text('keterangan');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}
