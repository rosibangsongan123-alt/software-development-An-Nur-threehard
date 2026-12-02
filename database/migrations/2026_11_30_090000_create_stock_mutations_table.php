<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #26 — Stok Keluar API: tabel stock_mutations.
 *
 * Satu baris = satu catatan pergerakan stok. Tahap ini hanya menulis tipe
 * "out" (pengurangan stok: barang rusak, hilang, retur, sample). Kolom
 * "type" tetap disimpan supaya Issue #27 (Stok Masuk) bisa memakai tabel
 * yang sama tanpa migrasi baru.
 *
 * Stok aktual TIDAK disimpan di sini — sumber kebenaran tetap
 * product_variants.stock. Tabel ini hanya jejak audit, jadi mutasi keluar
 * mengurangi stok varian lewat satu transaksi (lihat StockMutationController::out).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 10)->default('out');   // out | in
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->unsignedInteger('quantity');           // jumlah keluar, selalu positif
            $table->string('reason', 30);                  // rusak | hilang | retur | sample
            $table->text('keterangan');                    // wajib diisi (aturan Issue #26)
            $table->date('occurred_at');                   // tanggal keluar (field FE: tanggal)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'occurred_at']);
            $table->index('product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
