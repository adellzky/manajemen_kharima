<?php

namespace App\Admin\Controllers;

use App\Models\Barang;
use App\Models\Hutang;
use App\Models\Pelanggan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class HutangController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(Hutang::with(['pelanggan', 'barang']), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('pelanggan.nama_pelanggan', 'Pelanggan');
            $grid->column('barang.nama_barang', 'Barang');
            $grid->column('kategori');
            $grid->column('jumlah');
            $grid->column('total_bayar')->display(function ($val) {
                return 'Rp ' . number_format($val, 0, ',', '.');
            });
            $grid->column('tanggal_pinjam')->sortable();
            $grid->column('keterangan');
            $grid->column('status')->label([
                'Lunas' => 'success',
                'Belum' => 'danger',
            ]);

            $grid->model()->orderBy('id', 'desc');

            // Filter
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->expand(false);
                $filter->like('pelanggan.nama_pelanggan', 'Pelanggan');
                $filter->between('tanggal_pinjam', 'Tanggal Pinjam')->date();
                $filter->equal('status')->select([
                    'Lunas' => 'Lunas',
                    'Belum' => 'Belum Lunas',
                ]);
                $filter->like('keterangan', 'Keterangan');
            });

            // CUSTOM BUTTON EXPORT PDF
            $grid->tools(function (Grid\Tools $tools) {
                // generate URL export dengan filter yang sedang aktif
                $url = url('admin/hutang/export-pdf').'?'.request()->getQueryString();

                $tools->append(
                    "<a href='{$url}' target='_blank' class='btn btn-sm btn-primary'>
                        <i class='fa fa-file-pdf-o'></i> Export PDF
                    </a>"
                );
            });

        });
    }


    public function exportPdf()
    {
        $query = Hutang::query()->with('pelanggan');

        // --- AMBIL & NORMALISASI INPUT ---
        $req        = request();

        // pelanggan bisa datang sebagai:
        // - ?pelanggan=CV Amanda
        // - ?pelanggan[nama_pelanggan]=CV Amanda
        // - atau bentuk lain dari filter Dcat
        $pelangganRaw = $req->input('pelanggan');
        $pelanggan    = $req->input('pelanggan.nama_pelanggan'); // dot-notation kalau ada

        if (is_null($pelanggan)) {
            if (is_string($pelangganRaw)) {
                $pelanggan = $pelangganRaw;
            } elseif (is_array($pelangganRaw)) {
                // tangani variasi struktur
                if (isset($pelangganRaw['nama_pelanggan'])) {
                    $pelanggan = $pelangganRaw['nama_pelanggan'];
                    if (is_array($pelanggan)) {
                        // misal: ['like' => 'CV Amanda'] atau ['value' => '...']
                        $pelanggan = $pelanggan['like'] ?? $pelanggan['value'] ?? reset($pelanggan) ?? '';
                    }
                } else {
                    $pelanggan = $pelangganRaw['like'] ?? $pelangganRaw['value'] ?? reset($pelangganRaw) ?? '';
                }
            } else {
                $pelanggan = '';
            }
        }

        $tanggal    = $req->input('tanggal_pinjam'); // bisa array [start,end] atau string
        $status     = $req->input('status');
        $keterangan = $req->input('keterangan');

        // --- FORMAT TANGGAL UNTUK DITAMPILKAN ---
        $tanggalText = '-';
        if (is_array($tanggal) && isset($tanggal['start'], $tanggal['end'])) {
            $start = $tanggal['start'] ? Carbon::parse($tanggal['start'])->translatedFormat('d F Y') : '';
            $end   = $tanggal['end']   ? Carbon::parse($tanggal['end'])->translatedFormat('d F Y')   : '';
            $tanggalText = trim($start.' s/d '.$end);
        } elseif (is_string($tanggal) && $tanggal !== '') {
            $tanggalText = Carbon::parse($tanggal)->translatedFormat('d F Y');
        }

        // --- FILTER QUERY ---
        if (is_string($pelanggan) && trim($pelanggan) !== '') {
            $query->whereHas('pelanggan', function($q) use ($pelanggan) {
                $q->where('nama_pelanggan', 'like', '%'.trim($pelanggan).'%');
            });
        }

        if (is_array($tanggal) && isset($tanggal['start'],$tanggal['end']) && $tanggal['start'] && $tanggal['end']) {
            $query->whereBetween('tanggal_pinjam', [$tanggal['start'], $tanggal['end']]);
        } elseif (is_string($tanggal) && $tanggal !== '') {
            $query->whereDate('tanggal_pinjam', $tanggal);
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if (is_string($keterangan) && trim($keterangan) !== '') {
            $query->where('keterangan', 'like', '%'.trim($keterangan).'%');
        }

        // --- DATA & TOTAL ---
        $data       = $query->get();
        $totalBayar = $data->sum('total_bayar');

        // --- SIMPAN FILTER UNTUK DITAMPILKAN DI PDF ---
        $filters = [
            'pelanggan'  => $pelanggan,
            'tanggal'    => $tanggalText,
            'status'     => $status,
            'keterangan' => $keterangan,
        ];

        // --- GENERATE PDF ---
        $pdf = Pdf::loadView('pdf.hutang', [
            'data'       => $data,
            'totalBayar' => $totalBayar,
            'filters'    => $filters,
        ])->setPaper('A4', 'portrait');

        return $pdf->download('laporan-hutang.pdf');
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
        return Show::make($id, new Hutang(['pelanggan', 'barang']), function (Show $show) {
            $show->field('id');
            $show->field('pelanggan.nama_pelanggan', 'Pelanggan');
            $show->field('barang.nama_barang', 'Barang');
            $show->field('kategori');
            $show->field('jumlah');
            $show->field('total_bayar');
            $show->field('tanggal_pinjam');
            $show->field('keterangan');
            $show->field('status')->using([
                'Lunas' => 'Lunas',
                'Belum' => 'Belum',
            ]);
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
        return Form::make(new Hutang(), function (Form $form) {
            $form->select('id_pelanggan', 'Pelanggan')
                ->options(Pelanggan::pluck('nama_pelanggan', 'id'))
                ->required();

            $barang = Barang::pluck('nama_barang', 'id');

            $form->select('barang_id', 'Barang')
                ->options($barang)
                ->default(null);

            $form->text('kategori', 'Kategori')
                ->placeholder('Isi kategori jika tidak pilih barang');

            $form->number('jumlah', 'Jumlah')->default(1)->required();

            $form->currency('total_bayar', 'Total Bayar')
                ->symbol('Rp');

            $form->date('tanggal_pinjam', 'Tanggal Pinjam')
                ->default(date('Y-m-d'))
                ->required();

            $form->textarea('keterangan');

            $form->radio('status')->options([
                'Lunas' => 'Lunas',
                'Belum' => 'Belum',
            ])->default('Belum');

            // Hitung total saat simpan
            $form->saving(function (Form $form) {
                $barangId = $form->barang_id;
                $qty = (int) $form->jumlah;

                if (!empty($barangId) && $qty > 0) {
                    if ($barang = Barang::find($barangId)) {
                        $form->total_bayar = $barang->harga_jual * $qty;
                    }
                }
            });

            // Kurangi stok setelah tersimpan
            $form->saved(function (Form $form, $result) {
                if ($form->isCreating()) { // hanya saat tambah baru
                    $barangId = $form->barang_id;
                    $qty = (int) $form->jumlah;

                    if (!empty($barangId) && $qty > 0) {
                        $barang = Barang::find($barangId);
                        if ($barang) {
                            $barang->stok = max(0, $barang->stok - $qty); // pastikan tidak negatif
                            $barang->save();
                        }
                    }
                }
            });

            // Kirim harga barang ke JS
            $hargaBarang = json_encode(Barang::pluck('harga_jual','id')->toArray());

            $form->script = <<<JS
            var hargaBarang = {$hargaBarang};

            function hitungTotal() {
                var barangId = $('select[name="barang_id"]').val();
                var jumlah   = $('input[name="jumlah"]').val();

                if (barangId && jumlah > 0) {
                    var harga = hargaBarang[barangId] ?? 0;
                    var total = harga * jumlah;
                    $('input[name="total_bayar"]').val(total).prop('disabled', true);
                } else {
                    $('input[name="total_bayar"]').val('').prop('disabled', false);
                }
            }

            $(document).on('change keyup', 'select[name="barang_id"], input[name="jumlah"]', function(){
                hitungTotal();
            });

            // panggil pertama kali
            hitungTotal();
            JS;
        });
    }




}
