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
    Schema::create('piutang', function (Blueprint $table) {
        $table->id('id_piutang');
        $table->string('jenis'); // Jenis piutang
        $table->unsignedBigInteger('id_faktur')->nullable();
        $table->unsignedBigInteger('id_royalti')->nullable();
        $table->unsignedBigInteger('id_lokasi');
        $table->decimal('jumlah', 12, 2)->default(0);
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
        Schema::dropIfExists('piutang');
    }
};
