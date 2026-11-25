<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Nama tabel eksplisit pada database
     */
    protected $table = 'products';

    /**
     * Kolom primary key non-standar tabel products
     */
    protected $primaryKey = 'id_product';

    /**
     * Atribut yang diizinkan untuk diisi secara massal (Mass Assignment Protection)
     */
    protected $fillable = [
        'name_product',
        'stock_product',
        'price_product',
        'desc_product',
        'id_category',
    ];
}






