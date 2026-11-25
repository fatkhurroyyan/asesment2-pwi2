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
        Schema::create('category_product', function (Blueprint $table) {
            $table->id('id_category');                  // Kolom Primary Key (BIGINT UNSIGNED AUTO_INCREMENT)
            $table->string('category_name', 150);       // Nama Kategori (VARCHAR 150)
            $table->text('description')->nullable();    // Deskripsi Kategori (TEXT, opsional)
            $table->timestamps();                       // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
