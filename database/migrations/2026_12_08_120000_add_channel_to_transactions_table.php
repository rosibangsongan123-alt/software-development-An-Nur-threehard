<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #44 — Transactions & Payments API.
 *
 * QRIS tidak lagi berdiri sendiri sebagai metode bayar: ia jadi SALAH SATU
 * pilihan di bawah metode Transfer (QRIS, DANA, OVO, GoPay, ShopeePay, BRI,
 * BCA, Mandiri, BNI). Kolom `channel` menyimpan pilihan itu.
 *
 * Tunai -> channel NULL. Transfer -> channel wajib diisi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table->string('channel', 20)->nullable()->after('metode_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table->dropColumn('channel');
        });
    }
};
