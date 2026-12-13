<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel transactions — sumber angka omset & grafik penjualan.
 *
 * Satu baris = satu transaksi yang dibayar di kasir. Kartu "Total Omset Hari
 * Ini" (GET /api/omset) dan bar grafik (GET /api/omset/chart) sama-sama
 * membaca tabel ini, jadi angkanya selalu sinkron.
 *
 * Sengaja memakai hasTable(): di database lokal tabel ini sudah ada (dibuat
 * manual sebelum ada migrasi), jadi migrate tidak boleh gagal.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions')) {
            return;
        }

        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('metode_bayar', 20)->default('tunai'); // tunai | transfer | qris
            $table->string('channel', 30)->nullable();            // mis. qris: gopay / ovo
            $table->integer('total')->default(0);                  // rupiah, sudah dijumlah
            $table->integer('jumlah_unit')->default(0);            // total unit terjual
            $table->text('items')->nullable();                     // JSON rincian item
            $table->date('tanggal');                               // tanggal transaksi
            $table->timestamp('voided_at')->nullable();            // di-void -> tidak dihitung
            $table->timestamps();

            $table->index(['tanggal', 'voided_at']);
            $table->index('branch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
