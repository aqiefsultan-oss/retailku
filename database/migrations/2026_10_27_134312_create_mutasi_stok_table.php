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
    Schema::create('mutasi_stok', function (Blueprint $table) {
        $table->id('id_mutasi');
        $table->unsignedBigInteger('id_produk');
        $table->unsignedBigInteger('id_lokasi');
        $table->integer('jumlah');
        $table->string('jenis'); // Masuk / Keluar / Transfer
        $table->string('ref_tipe')->nullable(); // Penjualan / PO / Penyesuaian
        $table->unsignedBigInteger('ref_id')->nullable();
        $table->unsignedBigInteger('id_pengguna');
        $table->dateTime('waktu');
        $table->timestamps();

        $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
        $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok');
    }
};
