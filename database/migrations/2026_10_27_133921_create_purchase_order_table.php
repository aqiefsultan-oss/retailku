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
    Schema::create('po', function (Blueprint $table) {
        $table->id('id_po');
        $table->unsignedBigInteger('id_supplier');
        $table->unsignedBigInteger('id_lokasi');
        $table->unsignedBigInteger('id_pembuat'); // pengguna yang membuat PO
        $table->date('tanggal');
        $table->bigInteger('total')->default(0);
        $table->string('status'); // Pending / Selesai / Batal
        $table->timestamps();

        $table->foreign('id_supplier')->references('id_supplier')->on('supplier')->onDelete('cascade');
        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
        $table->foreign('id_pembuat')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order');
    }
};
