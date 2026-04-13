<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use League\CommonMark\Reference\Reference;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

     Schema::create('pengajuan', function (Blueprint $table) {
        $table->string('no_faktur')->primary();
        $table->date('tgl_faktur');
        $table->string('nama_konsumen');
        $table->string('kode_barang');
        $table->integer('jumlah');
        $table->string('harga_satuan');
        $table->integer('harga_total');
        $table->timestamps();

        $table->foreign('kode_barang')
            ->references('kode_barang')
            ->on('barang')
            ->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
