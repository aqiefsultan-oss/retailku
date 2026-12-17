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
    Schema::create('stok', function (Blueprint $table) {
        $table->unsignedBigInteger('id_produk');
        $table->unsignedBigInteger('id_lokasi');
        $table->integer('jumlah')->default(0);
        $table->timestamps();

        // Composite primary key dan foreign key
        $table->primary(['id_produk', 'id_lokasi']);
        $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
        $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');
    }
};
