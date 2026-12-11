<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #36 — CRUD Pengeluaran Operasional (Operational Expense CRUD).
 *
 * Endpoint: GET/POST/PUT/DELETE /api/expenses
 * Digunakan untuk merekam biaya operasional toko (sewa, listrik, handphone, dst).
 */
return new class extends Migration {
    public function up(): void {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->nullOnDelete();      // kasir/owner yang merekam
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete(); // cabang opsional
            $table->decimal('amount', 15, 2);       // jumlah biaya (rupiah)
            $table->string('description', 255);     // keterangan/deskripsi
            $table->string('category', 100)->default('lainnya'); // sewa, listrik, handphone, lainnya
            $table->date('expense_date')->default(now()->toDateString()); // tanggal pengeluaran
            $table->timestamps();
            // Cepat dapat filter per cabang dan tanggal
            $table->index(['branch_id', 'expense_date']);
            $table->index(['user_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('expenses');
    }
};