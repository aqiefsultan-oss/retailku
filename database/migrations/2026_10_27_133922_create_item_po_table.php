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
    Schema::create('item_po', function (Blueprint $table) {
        $table->id('id_item');
        $table->unsignedBigInteger('id_po');
        $table->unsignedBigInteger('id_produk');
        $table->integer('qty');
        $table->decimal('harga_beli', 12, 2);
        $table->timestamps();

        $table->foreign('id_po')->references('id_po')->on('po')->onDelete('cascade');
        $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_po');
    }
};
