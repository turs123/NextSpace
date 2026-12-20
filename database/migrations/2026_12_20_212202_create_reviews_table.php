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
    Schema::create('reviews', function (Blueprint $table) {
        $table->string('id_review', 10)->primary();
        $table->string('id_product', 10);
        $table->string('id_user', 10);
        $table->unsignedTinyInteger('rating');
        $table->text('komentar')->nullable();
        $table->timestamps();

        $table->foreign('id_product')
              ->references('id_product')
              ->on('products')
              ->onDelete('cascade');

        $table->foreign('id_user')
              ->references('id_user')
              ->on('users')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
