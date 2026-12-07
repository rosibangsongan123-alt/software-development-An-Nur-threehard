<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #27 — Stok Masuk API: kolom supplier di stock_mutations.
 *
 * Halaman owner/stok_masuk punya field "Supplier / Sumber" (nama supplier atau
 * nomor PO) dan kolom SUPPLIER di tabel riwayat. Kolom itu belum ada di tabel
 * dari Issue #26, jadi ditambah sebagai kolom nullable: catatan stok keluar
 * lama tetap sah (supplier = null) dan tidak ada data yang diubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_mutations', function (Blueprint $table): void {
            $table->string('supplier', 120)->nullable()->after('reason');
        });
    }

    public function down(): void
    {
        Schema::table('stock_mutations', function (Blueprint $table): void {
            $table->dropColumn('supplier');
        });
    }
};
