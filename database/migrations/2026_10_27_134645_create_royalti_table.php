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
    Schema::create('royalti', function (Blueprint $table) {
        $table->id('id_royalti');
        $table->unsignedBigInteger('id_lokasi');
        $table->string('periode'); // Contoh: Oktober 2026
        $table->decimal('total_penjualan', 12, 2)->default(0);
        $table->decimal('persen', 5, 2)->default(0); // Persentase royalti
        $table->decimal('jumlah', 12, 2)->default(0); // Nominal royalti yang dibayar
        $table->timestamps();

        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('royalti');
    }
};
