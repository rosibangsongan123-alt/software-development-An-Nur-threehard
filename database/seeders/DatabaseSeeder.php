<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cabang contoh (Issue #7).
        $cabangPusat = Branch::firstOrCreate(
            ['name' => 'An-Nur Pusat'],
            [
                'address' => 'Jl. Merdeka No. 1, Surabaya',
                'phone' => '0315550001',
                'is_active' => true,
            ]
        );

        Branch::firstOrCreate(
            ['name' => 'An-Nur Cabang Sidoarjo'],
            [
                'address' => 'Jl. Ahmad Yani No. 88, Sidoarjo',
                'phone' => '0347770002',
                'is_active' => true,
            ]
        );

        // Akun Owner untuk uji login (Issue #6). Password diganti setelah go-live.
        // Owner kantor pusat tidak terikat satu cabang (branch_id = null).
        $owner = User::firstOrCreate(
            ['email' => 'owner@annur.test'],
            [
                'name' => 'Owner An-Nur',
                'password' => 'password',
                'password_plain' => 'password',
                'role' => User::ROLE_OWNER,
                'is_active' => true,
            ]
        );

        // Contoh Kasir di kantor pusat.
        User::firstOrCreate(
            ['email' => 'kasir@annur.test'],
            [
                'name' => 'Kasir Pusat',
                'password' => 'password',
                'password_plain' => 'password',
                'role' => User::ROLE_KASIR,
                'is_active' => true,
                'branch_id' => $cabangPusat->id,
            ]
        );

        // Produk contoh (Issue #8) — biar halaman Kelola Produk tidak kosong.
        $produk = Product::firstOrCreate(
            ['name' => 'Sepatu Sneakers Casual'],
            [
                'description' => 'Sepatu santai untuk sehari-hari',
                'category' => 'Sepatu',
                'is_active' => true,
            ]
        );

        // Varian contoh biar produk bisa langsung dijual/tampil harga+stok.
        ProductVariant::firstOrCreate(
            ['sku' => 'SP-001-42-HIT'],
            [
                'product_id' => $produk->id,
                'size' => '42',
                'color' => 'Hitam',
                'price' => 250000,
                'stock' => 12,
                'branch_id' => $cabangPusat->id,
                'is_active' => true,
            ]
        );
    }
}
