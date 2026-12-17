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
    Schema::create('penjualan', function (Blueprint $table) {
        $table->id('id_penjualan');
        $table->string('no_transaksi')->unique();
        $table->unsignedBigInteger('id_shift');
        $table->unsignedBigInteger('id_pengguna');
        $table->unsignedBigInteger('id_lokasi');
        $table->dateTime('waktu');
        $table->string('metode_bayar'); // Tunai / Transfer / QRIS
        $table->decimal('diskon', 12, 2)->default(0);
        $table->decimal('total', 12, 2)->default(0);
        $table->timestamps();

        $table->foreign('id_shift')->references('id_shift')->on('shift')->onDelete('cascade');
        $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
