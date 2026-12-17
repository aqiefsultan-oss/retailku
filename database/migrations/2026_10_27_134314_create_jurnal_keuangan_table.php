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
    Schema::create('jurnal_keuangan', function (Blueprint $table) {
        $table->id('id_jurnal');
        $table->date('tanggal');
        $table->unsignedBigInteger('id_lokasi');
        $table->string('akun'); // Nama akun (Kas, Penjualan, HPP, dll.)
        $table->decimal('debit', 12, 2)->default(0);
        $table->decimal('kredit', 12, 2)->default(0);
        $table->string('ref_tipe')->nullable();
        $table->unsignedBigInteger('ref_id')->nullable();
        $table->timestamps();

        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurnal_keuangan');
    }
};
