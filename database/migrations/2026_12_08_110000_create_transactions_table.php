<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #44 — Transactions & Payments API.
 *
 * Satu baris = satu transaksi YANG SUDAH dibayar (bukan draf).
 * Menyimpan record penjualan beserta metode bayarnya: Tunai, Transfer, QRIS.
 *
 * Isi keranjang disimpan sebagai JSON (kolom `items`) — snapshot sku, nama,
 * harga, jumlah, subtotal yang dihitung server saat checkout (Issue #42),
 * supaya riwayat tetap terbaca walau produk berubah belakangan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();   // kasir
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('metode_bayar', 10)->default('tunai');       // tunai | transfer | qris
            $table->unsignedBigInteger('total')->default(0);            // nilai transaksi (rupiah)
            $table->unsignedInteger('jumlah_unit')->default(0);         // total unit semua item
            $table->json('items')->nullable();                          // snapshot isi keranjang
            $table->date('tanggal');
            $table->timestamps();

            $table->index(['branch_id', 'tanggal']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
