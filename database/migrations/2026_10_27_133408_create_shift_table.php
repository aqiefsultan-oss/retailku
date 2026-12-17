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
    Schema::create('shift', function (Blueprint $table) {
        $table->id('id_shift');
        $table->unsignedBigInteger('id_pengguna');
        $table->unsignedBigInteger('id_lokasi');
        $table->dateTime('waktu_buka')->nullable();
        $table->dateTime('waktu_tutup')->nullable();
        $table->decimal('kas_awal', 12, 2)->default(0);
        $table->decimal('kas_akhir', 12, 2)->default(0);
        $table->timestamps();

        $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift');
    }
};
