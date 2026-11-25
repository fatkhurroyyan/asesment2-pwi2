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
            $table->id('id_product');                   // Kolom Primary Key (BIGINT UNSIGNED AUTO_INCREMENT)
            $table->string('name_product', 150);        // Nama Produk Makanan (VARCHAR 150)
            $table->integer('stock_product');           // Jumlah Stok Produk (INT)
            $table->integer('price_product');           // Harga Produk Satuan (INT)
            $table->text('desc_product');               // Deskripsi / Saus / Keterangan (TEXT)
            $table->integer('id_category');             // ID Kategori (INT)
            $table->timestamps();                       // created_at & updated_at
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
