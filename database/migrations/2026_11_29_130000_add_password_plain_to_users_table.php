<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Issue #9 — Kelola Akun Kasir: kolom password_plain.
 *
 * Password asli disimpan sebagai hash bcrypt (kolom `password`) sehingga nilainya
 * tidak bisa dibaca ulang. Halaman Owner menampilkan "********" dan menyingkap
 * isinya saat kursor diarahkan, jadi salinan teks polos perlu disimpan di kolom
 * terpisah. Kolom ini hanya untuk kenyamanan admin internal — jangan dipakai
 * untuk login, dan jangan diberi nilai dari sumber luar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('password_plain', 100)->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('password_plain');
        });
    }
};
