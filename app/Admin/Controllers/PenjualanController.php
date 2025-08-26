<?php

namespace App\Admin\Controllers;

use App\Models\Penjualan;
use App\Models\Barang;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Admin;
use Dcat\Admin\Http\Controllers\AdminController;

class PenjualanController extends AdminController
{
    // Grid (tabel daftar penjualan)
    protected function grid()
    {
        return Grid::make(Penjualan::with(['barang', 'adminUser']), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('adminUser.name', 'Nama User');
            $grid->column('barang.nama_barang', 'Nama Barang');
            $grid->column('tanggal');
            $grid->column('jumlah');
            $grid->column('total_pembayaran')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('metode_pembayaran', 'Metode Pembayaran')->using([
                'Cash' => 'Cash',
                'Qris' => 'QRIS',
                'Transfer' => 'Transfer',
            ])->label([
                'Cash' => 'primary',
                'Qris' => 'success',
                'Transfer' => 'info',
            ]);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false); // supaya default tidak auto terbuka
                $filter->between('tanggal', 'Tanggal Penjualan')->date();
                $filter->like('adminUser.username', 'Nama User');
                $filter->like('barang.nama_barang', 'Nama Barang');
            });

        });
    }

    // Detail per penjualan
    protected function detail($id)
    {
        return Show::make($id, Penjualan::with(['barang', 'adminUser']), function (Show $show) {
            $show->field('id', 'ID');
            $show->field('adminUser.name', 'Admin User'); // username
            $show->field('barang.nama_barang', 'Nama Barang'); // nama_barang
            $show->field('tanggal', 'Tanggal Penjualan');
            $show->field('jumlah', 'Jumlah');
            $show->field('total_pembayaran', 'Total Pembayaran')->as(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $show->field('metode_pembayaran', 'Metode Pembayaran');
            $show->field('created_at', 'Dibuat');
            $show->field('updated_at', 'Diupdate');
        });
    }


    // Form tambah/edit
    protected function form()
    {
        return Form::make(new Penjualan(), function (Form $form) {
            $form->display('id');

            // otomatis ambil nama admin yang sedang login
            $form->display('admin_user_id', 'Admin')
                ->default(Admin::user()->name);

            $form->select('barang_id', 'Barang')
                ->options(Barang::pluck('nama_barang', 'id'))
                ->required();

            $form->datetime('tanggal')->required();
            $form->number('jumlah')->min(1)->default(1)->required();

            // total pembayaran otomatis muncul (readonly)
            $form->text('total_pembayaran', 'Total Pembayaran')->readonly();

            $form->radio('metode_pembayaran', 'Metode Pembayaran')
                ->options([
                    'Cash' => 'Cash',
                    'Qris' => 'QRIS',
                    'Transfer' => 'Transfer',
                ])->default('cash')->required();

            $form->display('created_at');
            $form->display('updated_at');

            // simpan harga semua barang ke variabel JS
            $barangPrices = Barang::pluck('harga_jual', 'id')->toArray();
            $barangPricesJson = json_encode($barangPrices);

            $form->html(<<<HTML
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        var barangPrices = {$barangPricesJson};

                        function hitungTotal() {
                            var barangId = document.querySelector("select[name='barang_id']").value;
                            var jumlah = parseInt(document.querySelector("input[name='jumlah']").value) || 0;
                            var totalField = document.querySelector("input[name='total_pembayaran']");

                            if (!barangId || !barangPrices[barangId]) {
                                totalField.value = "";
                                return;
                            }

                            var harga = parseFloat(barangPrices[barangId]);
                            var total = jumlah * harga;
                            totalField.value = total;
                        }

                        document.querySelector("select[name='barang_id']").addEventListener("change", hitungTotal);
                        document.querySelector("input[name='jumlah']").addEventListener("input", hitungTotal);
                    });
                </script>
            HTML);

            // tetap dihitung ulang di backend sebelum simpan
            $form->saving(function (Form $form) {
                // isi otomatis admin_user_id
                $form->admin_user_id = Admin::user()->id;

                if ($form->barang_id && $form->jumlah) {
                    $barang = Barang::find($form->barang_id);
                    if ($barang) {
                        $form->total_pembayaran = $barang->harga_jual * $form->jumlah;

                        // kurangi stok barang
                        $barang->stok = max(0, $barang->stok - $form->jumlah);
                        $barang->save();
                    } else {
                        $form->total_pembayaran = 0;
                    }
                }
            });
        });
    }


}
