<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the product index page with pagination status details', function (): void {
    Product::create([
        'name_product'  => 'Steak Wagyu Beef',
        'stock_product' => 25,
        'price_product' => 85000,
        'desc_product'  => 'Blackpepper mushroom sauce',
        'id_category'   => 1,
    ]);

    $response = $this->get('/product');

    $response->assertOk()
        ->assertSee('Steak Wagyu Beef')
        ->assertSee('Rp. 85.000')
        ->assertSee('Halaman : 1')
        ->assertSee('Jumlah Data : 1')
        ->assertSee('Data Per Halaman : 10');
});

it('renders the add product form page', function (): void {
    $this->get('/product/addProduct')
        ->assertOk()
        ->assertSee('Tambah Data Produk');
});

it('validates empty form submission with Indonesian error messages', function (): void {
    $response = $this->from('/product/addProduct')->post('/product', []);

    $response->assertRedirect('/product/addProduct')
        ->assertSessionHasErrors([
            'name_product'  => 'Nama produk wajib diisi.',
            'stock_product' => 'Stok produk wajib diisi.',
            'price_product' => 'Harga produk wajib diisi.',
            'desc_product'  => 'Deskripsi produk wajib diisi.',
        ]);
});

it('validates product name minimum and maximum character length', function (): void {
    // Less than 4 characters
    $this->from('/product/addProduct')->post('/product', [
        'name_product'  => 'Teh',
        'stock_product' => 10,
        'price_product' => 5000,
        'desc_product'  => 'Minuman segar',
    ])->assertSessionHasErrors([
        'name_product' => 'Nama produk minimal 4 karakter.',
    ]);

    // More than 20 characters
    $this->from('/product/addProduct')->post('/product', [
        'name_product'  => 'Paket Spesial Ayam Bakar Madu Jumbo',
        'stock_product' => 10,
        'price_product' => 45000,
        'desc_product'  => 'Saus madu bakar spesial',
    ])->assertSessionHasErrors([
        'name_product' => 'Nama produk maksimal 20 karakter.',
    ]);
});

it('validates negative stock product value', function (): void {
    $this->from('/product/addProduct')->post('/product', [
        'name_product'  => 'Burger Spesial',
        'stock_product' => -5,
        'price_product' => 25000,
        'desc_product'  => 'Saus keju mayo spesial',
    ])->assertSessionHasErrors([
        'stock_product' => 'Stok produk tidak boleh kurang dari 0.',
    ]);
});

it('stores a valid product and redirects with flash message', function (): void {
    $response = $this->post('/product', [
        'name_product'  => 'Steak Wagyu Beef',
        'stock_product' => 25,
        'price_product' => 85000,
        'desc_product'  => 'Blackpepper mushroom sauce',
    ]);

    $response->assertRedirect('/product')
        ->assertSessionHas('message', 'Data Berhasil Ditambahkan');

    expect(Product::where('name_product', 'Steak Wagyu Beef')->exists())->toBeTrue();
});

