<?php

namespace App\Providers;

use App\Models\Pemasukan;
use App\Models\Penjualan;
use App\Models\Fotocopy;
use Carbon\Carbon;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Saat ada penjualan baru
        Penjualan::created(function ($penjualan) {
            $tanggal = Carbon::parse($penjualan->tanggal)->toDateString();

            $pemasukan = Pemasukan::firstOrNew(['tanggal' => $tanggal]);
            $pemasukan->total_penjualan += $penjualan->total_pembayaran;
            $pemasukan->total_pemasukan = $pemasukan->total_penjualan + $pemasukan->total_fotocopy;
            $pemasukan->save();
        });

        // Saat ada fotocopy baru
        Fotocopy::created(function ($fotocopy) {
            $tanggal = Carbon::parse($fotocopy->tanggal)->toDateString();

            $pemasukan = Pemasukan::firstOrNew(['tanggal' => $tanggal]);
            $pemasukan->total_fotocopy += $fotocopy->total_harga;
            $pemasukan->total_pemasukan = $pemasukan->total_penjualan + $pemasukan->total_fotocopy;
            $pemasukan->save();
        });
    }
}
