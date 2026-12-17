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
    Schema::create('faktur_franchise', function (Blueprint $table) {
        $table->id('id_faktur');
        $table->unsignedBigInteger('id_lokasi'); // lokasi cabang franchise
        $table->date('tanggal');
        $table->decimal('total', 12, 2)->default(0);
        $table->string('status'); // Belum Lunas / Lunas
        $table->timestamps();

        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktur_franchise');
    }
};
