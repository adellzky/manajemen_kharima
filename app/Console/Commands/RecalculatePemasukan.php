<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pemasukan;
use App\Models\Penjualan;
use App\Models\Fotocopy;
use Illuminate\Support\Facades\DB;

class RecalculatePemasukan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pemasukan:recalculate';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hitung ulang data pemasukan harian berdasarkan penjualan dan fotocopy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Menghapus data pemasukan lama...');
        Pemasukan::truncate();

        $this->info('Menghitung ulang pemasukan...');
        $dates = Penjualan::select(DB::raw('DATE(tanggal) as tanggal'))
            ->union(Fotocopy::select('tanggal'))
            ->groupBy('tanggal')
            ->pluck('tanggal');

        foreach ($dates as $tanggal) {
            $totalPenjualan = Penjualan::whereDate('tanggal', $tanggal)->sum('total_pembayaran');
            $totalFotocopy  = Fotocopy::whereDate('tanggal', $tanggal)->sum('total_harga');

            Pemasukan::create([
                'tanggal' => $tanggal,
                'total_penjualan' => $totalPenjualan,
                'total_fotocopy' => $totalFotocopy,
                'total_pemasukan' => $totalPenjualan + $totalFotocopy,
            ]);
        }

        $this->info('Rekalkulasi selesai.');
    }
}

