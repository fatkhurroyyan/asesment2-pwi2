<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // CategorySeeder dipanggil lebih dulu karena id_category pada tabel products merujuk ke tabel kategori
        $this->call(CategorySeeder::class);
        $this->call(ProductSeeder::class);
    }
}