<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #25 — batas stok minimum per varian.
 *
 * Low stock = stock <= min_stock. Dulu ambang stok menipis di-hardcode (<= 5)
 * di ProductVariantController, jadi tiap cabang/produk harus pakai angka sama.
 * Kolom ini menyimpan ambangnya per varian; default 5 supaya data lama tetap
 * berperilaku seperti sebelumnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table): void {
            $table->unsignedInteger('min_stock')->default(5)->after('stock');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table): void {
            $table->dropColumn('min_stock');
        });
    }
};
