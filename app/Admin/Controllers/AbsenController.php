<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Absen;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class AbsenController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Absen(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('id_karyawan');
            $grid->column('tanggal');
            $grid->column('status');
            $grid->column('jam_masuk');
            $grid->column('jam_pulang');
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();
        
            $grid->filter(function (Grid\Filter $filter) {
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
        return Show::make($id, new Absen(), function (Show $show) {
            $show->field('id');
            $show->field('id_karyawan');
            $show->field('tanggal');
            $show->field('status');
            $show->field('jam_masuk');
            $show->field('jam_pulang');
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
        return Form::make(new Absen(), function (Form $form) {
            $form->display('id');
            $form->text('id_karyawan');
            $form->text('tanggal');
            $form->text('status');
            $form->text('jam_masuk');
            $form->text('jam_pulang');
        
            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}
