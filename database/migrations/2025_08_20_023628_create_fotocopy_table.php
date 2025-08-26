<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fotocopy', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_user_id');
            $table->enum('kategori', ['Foto Copy','Print', 'Print Copy', 'Cetak Foto']);
            $table->bigInteger('banyak');
            $table->integer('harga_satuan');
            $table->bigInteger('total_harga');
            $table->enum('metode_pembayaran', ['Cash','Qris','Transfer']);
            $table->date('tanggal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotocopy');
    }
};
