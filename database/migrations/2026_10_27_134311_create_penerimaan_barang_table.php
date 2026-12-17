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
    Schema::create('penerimaan_barang', function (Blueprint $table) {
        $table->id('id_penerimaan');
        $table->unsignedBigInteger('id_po');
        $table->unsignedBigInteger('id_penerima'); // pengguna yang menerima
        $table->date('tanggal');
        $table->string('status'); // Selesai / Sebagian
        $table->timestamps();

        $table->foreign('id_po')->references('id_po')->on('po')->onDelete('cascade');
        $table->foreign('id_penerima')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimaan_barang');
    }
};
