<?php

namespace Tests\Feature;

use App\Models\CategoryProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAndCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CategoryProduct::create([
            'category_name' => 'Makanan US',
            'description'   => 'Berisikan list makanan sedap khas Amerika',
        ]);
        CategoryProduct::create([
            'category_name' => 'Makanan Asia',
            'description'   => 'Berisikan list makanan sedap khas Asia',
        ]);
        CategoryProduct::create([
            'category_name' => 'Makanan Ringan',
            'description'   => 'Berisikan list makanan ringan',
        ]);
    }

    public function test_category_index_displays_paginated_categories(): void
    {
        $response = $this->get('/category');

        $response->assertStatus(200);
        $response->assertSee('Daftar Kategori');
        $response->assertSee('Makanan US');
        $response->assertSee('Makanan Asia');
        $response->assertSee('Makanan Ringan');
        $response->assertSee('Data Per Halaman : 5');
    }

    public function test_product_crud_flow_show_edit_update_and_destroy(): void
    {
        $product = Product::create([
            'name_product'  => 'Burger Spesial',
            'stock_product' => 15,
            'price_product' => 35000,
            'desc_product'  => 'Saus Keju Spesial',
            'id_category'   => 1,
        ]);

        // 1. Show Detail
        $detailResponse = $this->get("/product/{$product->id_product}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Detail Produk');
        $detailResponse->assertSee('Burger Spesial');
        $detailResponse->assertSee('35.000');

        // 2. Edit Form
        $editResponse = $this->get("/product/{$product->id_product}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Data Produk');
        $editResponse->assertSee('Burger Spesial');

        // 3. Update Product
        $updateResponse = $this->put("/product/{$product->id_product}", [
            'name_product'  => 'Burger Deluxe',
            'stock_product' => 25,
            'price_product' => 45000,
            'desc_product'  => 'Saus BBQ Deluxe',
        ]);
        $updateResponse->assertRedirect('/product');
        $this->assertDatabaseHas('products', [
            'id_product'    => $product->id_product,
            'name_product'  => 'Burger Deluxe',
            'stock_product' => 25,
            'price_product' => 45000,
        ]);

        // 4. Delete Product
        $deleteResponse = $this->delete("/product/{$product->id_product}");
        $deleteResponse->assertRedirect('/product');
        $this->assertDatabaseMissing('products', [
            'id_product' => $product->id_product,
        ]);
    }
}
