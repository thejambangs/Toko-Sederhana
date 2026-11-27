<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Awal
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data Kategori Awal
        $kat1 = Category::create([
            'nama_kategori' => 'Makanan & Minuman',
            'deskripsi' => 'Produk konsumsi harian'
        ]);

        $kat2 = Category::create([
            'nama_kategori' => 'Alat Tulis Kantor',
            'deskripsi' => 'Perlengkapan sekolah dan kantor'
        ]);

        // 3. Data Produk Awal
        Product::create([
            'category_id' => $kat1->id,
            'nama_produk' => 'Kopi Susu Botol 250ml',
            'harga' => 15000,
            'stok' => 50,
            'deskripsi' => 'Kopi susu siap minum'
        ]);

        Product::create([
            'category_id' => $kat2->id,
            'nama_produk' => 'Buku Tulis 58 Lembar',
            'harga' => 5000,
            'stok' => 100,
            'deskripsi' => 'Buku tulis bergaris standar'
        ]);
    }
}
