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
    Schema::create('products', function (Blueprint $table) {
        $table->string('id_product', 10)->primary();
        $table->string('id_category', 10);
        $table->string('brand', 50);
        $table->string('nama_produk', 150);
        $table->string('slug', 180)->unique();
        $table->text('deskripsi')->nullable();
        $table->string('gambar', 255)->nullable();
        $table->unsignedBigInteger('harga');
        $table->integer('stok')->default(0);
        $table->integer('berat_gram')->default(500);
        $table->timestamps();

        $table->foreign('id_category')
              ->references('id_category')
              ->on('categories')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
