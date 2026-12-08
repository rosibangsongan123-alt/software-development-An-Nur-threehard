<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #43 — Draf Transaksi API.
 *
 * Satu baris = satu transaksi TERTUNDA (belum dibayar, stok belum dipotong).
 * Kasir menyusun keranjang, menyimpannya sebagai draf, lalu melanjutkan /
 * membatalkannya kapan pun.
 *
 * Isi keranjang disimpan sebagai JSON (kolom `items`) supaya draf tetap bisa
 * dimuat walau produknya nanti berubah — harga & nama difoto saat draf dibuat,
 * dan dihitung ulang dari product_variants oleh controller, bukan dipercaya
 * dari body request.
 *
 * Tidak ada relasi ke stock_mutations: draf BELUM memotong stok. Pemotongan
 * baru terjadi saat draf dimuat lalu dibayar lewat POST /api/checkout (#42).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_drafts', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);                       // label draf, mis. "Pelanggan Anonim"
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->json('items');                              // [{varian_id, sku, nama, ukuran, harga, jumlah, subtotal}]
            $table->unsignedInteger('jumlah_unit')->default(0);  // total unit semua item
            $table->unsignedBigInteger('total')->default(0);     // nilai draf (rupiah)
            $table->string('metode_bayar', 10)->default('tunai');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('branch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_drafts');
    }
};
