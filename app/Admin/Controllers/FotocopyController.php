<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Fotocopy;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Admin;

use Dcat\Admin\Models\Administrator;

class FotocopyController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Fotocopy(['adminUser']), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->model()->orderBy('id', 'desc');

            $grid->column('adminUser.name', 'User');
            $grid->column('kategori', 'Kategori');
            $grid->column('banyak', 'Banyak');
            $grid->column('harga_satuan')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('total_harga')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('metode_pembayaran', 'Metode Pembayaran')->label([
                'Cash'     => 'success',
                'Qris'     => 'primary',
                'Transfer' => 'info',
            ]);
            $grid->column('tanggal', 'Tanggal')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel()->expand(false);

                // Filter kategori
                $filter->equal('kategori', 'Kategori')->select([
                    'Foto Copy'  => 'Foto Copy',
                    'Print'       => 'Print',
                    'Print Copy'  => 'Print Copy',
                    'Cetak Foto'  => 'Cetak Foto',
                ]);

                // Filter metode pembayaran
                $filter->equal('metode_pembayaran', 'Metode Pembayaran')->select([
                    'Cash'     => 'Cash',
                    'Qris'     => 'QRIS',
                    'Transfer' => 'Transfer',
                ]);

                // Filter tanggal dan user
                $filter->between('tanggal', 'Tanggal')->date();
                $filter->like('adminUser.name', 'User');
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
        return Show::make($id, new Fotocopy(), function (Show $show) {
            $show->field('id');
            $show->field('adminUser.name', 'User');
            $show->field('kategori');
            $show->field('banyak');
            $show->field('harga_satuan');
            $show->field('total_harga');
            $show->field('metode_pembayaran');
            $show->field('tanggal');
            $show->field('created_at');
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new Fotocopy(), function (Form $form) {
            $form->display('id');

            // User otomatis sesuai login
            $form->hidden('admin_user_id')->default(Admin::user()->id);
            $form->display('user', 'User')->default(Admin::user()->name);

            // Pilihan kategori ENUM
            $form->select('kategori', 'Kategori')
                ->options([
                    'Foto Copy'  => 'Foto Copy',
                    'Print'       => 'Print',
                    'Print Copy'  => 'Print Copy',
                    'Cetak Foto'  => 'Cetak Foto',
                ])
                ->required();

            // Input jumlah banyak
            $form->number('banyak', 'Banyak')->min(1)->required();

            // Input harga satuan manual
            $form->number('harga_satuan', 'Harga Satuan')->min(1)->required();

            // Total harga otomatis
            $form->text('total_harga', 'Total Harga')->readonly();

            // Metode pembayaran
            $form->radio('metode_pembayaran', 'Metode Pembayaran')
                ->options([
                    'Cash'     => 'Cash',
                    'Qris'     => 'QRIS',
                    'Transfer' => 'Transfer',
                ])
                ->required();

            // Isi tanggal otomatis
            $form->hidden('tanggal')->default(date('Y-m-d'));

            // Script perhitungan total realtime
            Admin::script(<<<'JS'
                (function(){
                    var qty    = $('input[name="banyak"]');
                    var price  = $('input[name="harga_satuan"]');
                    var total  = $('input[name="total_harga"]');

                    function update(){
                        var q = parseInt(qty.val()) || 0;
                        var p = parseInt(price.val()) || 0;
                        total.val(q * p);
                    }

                    update();
                    qty.on('input', update);
                    price.on('input', update);
                })();
            JS);

            // Proses sebelum simpan
            $form->saving(function (Form $form) {
                $form->admin_user_id = Admin::user()->id;
                $form->tanggal = date('Y-m-d');
                $form->total_harga = ((int) $form->banyak) * ((int) $form->harga_satuan);
            });
        });
    }




}
