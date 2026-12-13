<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #34 — Daily Cash Closing API.
 *
 * Satu baris = satu tutup kasir harian oleh satu kasir untuk satu tanggal.
 * Kolom sistem (tunai, transfer, dll) dihitung server dari tabel transactions,
 * bukan dari body request.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_closings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();    // kasir yang menutup
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete(); // cabang
            $table->date('tanggal');                                                          // tanggal tutup kasir

            // Dari sistem (dihitung server dari transactions)
            $table->unsignedBigInteger('modal_awal')->default(0);                             // kas awal / modal kasir
            $table->unsignedBigInteger('total_tunai')->default(0);                             // pendapatan tunai hari itu
            $table->unsignedBigInteger('total_transfer')->default(0);                          // pendapatan transfer/QRIS hari itu
            $table->unsignedBigInteger('total_seharusnya')->default(0);                        // modal_awal + total_tunai

            // Dari input kasir (fisik)
            $table->unsignedBigInteger('uang_fisik')->default(0);                              // uang tunai fisik di laci
            $table->bigInteger('selisih')->default(0);                                          // uang_fisik - total_seharusnya
            $table->string('keterangan', 500)->nullable();                                      // alasan selisih (wajib jika selisih != 0)

            $table->timestamps();

            // Satu kasir, satu tanggal, satu closing
            $table->unique(['user_id', 'tanggal']);
            $table->index(['branch_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_closings');
    }
};
