<?php

use App\Admin\Controllers\AbsenController;
use App\Admin\Controllers\BarangController;
use App\Admin\Controllers\FotocopyController;
use App\Admin\Controllers\HutangController;
use App\Admin\Controllers\PelangganController;
use App\Admin\Controllers\PemasukanController;
use App\Admin\Controllers\PembayaranController;
use App\Admin\Controllers\PembelianController;
use App\Admin\Controllers\PengeluaranController;
use App\Admin\Controllers\PenghasilanController;
use App\Admin\Controllers\PenjualanController;
use App\Admin\Controllers\RekapHutangController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Dcat\Admin\Admin;

Admin::routes();

Route::group([
    'prefix'     => config('admin.route.prefix'),
    'namespace'  => config('admin.route.namespace'),
    'middleware' => config('admin.route.middleware'),
], function (Router $router) {

    $router->get('/', 'HomeController@index');
    $router->resource('/pelanggan', PelangganController::class);
    $router->resource('/barang', BarangController::class);
    $router->resource('/fotocopy', FotocopyController::class);
    $router->resource('/pembelian', PembelianController::class);
    $router->resource('/penjualan', PenjualanController::class);
    $router->get('hutang/export-pdf', [HutangController::class, 'exportPdf'])->name('hutang.export.pdf');
    $router->resource('hutang', HutangController::class);
    $router->resource('/pembayaran', PembayaranController::class);
    $router->resource('/rekapitulasi', RekapHutangController::class);
    $router->get('pemasukan/export-pdf', [PemasukanController::class, 'exportPdf'])->name('pemasukan.exportPdf');
    $router->resource('/pemasukan', PemasukanController::class);
    $router->resource('/pengeluaran', PengeluaranController::class);
    $router->get('penghasilan/export-pdf', [PenghasilanController::class, 'exportPdf'])->name('penghasilan.exportPdf');
    $router->resource('penghasilan', PenghasilanController::class);
    $router->resource('/absen', AbsenController::class);


});
