<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Issue #57 — Forgot & Reset Password API.
 *
 * Tabel password_reset_tokens sudah ada sejak migrasi users awal
 * (email, token, created_at); token disimpan hash, umur 60 menit.
 */
class ForgotPasswordApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: string}
     */
    private function buatToken(string $email): array
    {
        $user = User::factory()->owner()->create(['email' => $email]);
        $plain = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => Hash::make($plain),
            'created_at' => now(),
        ]);

        return [$user, $plain];
    }

    public function test_forgot_password_berhasil_buat_token_dan_kirim_email(): void
    {
        Notification::fake();
        $user = User::factory()->owner()->create(['email' => 'test@annur.test']);

        $res = $this->postJson('/api/forgot-password', ['email' => 'test@annur.test']);

        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'test@annur.test');

        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'test@annur.test']);
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_forgot_password_email_tidak_terdaftar_balas_ok_sama(): void
    {
        Notification::fake();

        $this->postJson('/api/forgot-password', ['email' => 'asing@annur.test'])
            ->assertOk()
            ->assertJsonPath('success', true);

        Notification::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'asing@annur.test']);
    }

    public function test_forgot_password_validasi_email_kosong_dan_salah_format(): void
    {
        $this->postJson('/api/forgot-password', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->postJson('/api/forgot-password', ['email' => 'bukan-email'])
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Format alamat email tidak valid.');
    }

    public function test_reset_password_berhasil_ganti_kata_sandi_dan_hapus_token(): void
    {
        [$user, $plain] = $this->buatToken('reset@annur.test');

        $res = $this->postJson('/api/reset-password', [
            'email' => 'reset@annur.test',
            'token' => $plain,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $res->assertOk()->assertJsonPath('success', true);

        $user->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $user->password));
        $this->assertEquals('passwordbaru123', $user->password_plain);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'reset@annur.test']);
    }

    public function test_reset_password_token_salah_ditolak_422(): void
    {
        [$user] = $this->buatToken('salah@annur.test');

        $this->postJson('/api/reset-password', [
            'email' => 'salah@annur.test',
            'token' => 'token-salah',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['token'])
            ->assertJsonPath('errors.token.0', 'Token reset tidak valid. Periksa kembali email Anda atau minta tautan baru.');

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_reset_password_token_kadaluarsa_ditolak_422(): void
    {
        $user = User::factory()->owner()->create(['email' => 'kadaluarsa@annur.test']);
        $plain = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'kadaluarsa@annur.test',
            'token' => Hash::make($plain),
            'created_at' => now()->subMinutes(61),
        ]);

        $this->postJson('/api/reset-password', [
            'email' => 'kadaluarsa@annur.test',
            'token' => $plain,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['token'])
            ->assertJsonPath('errors.token.0', 'Token reset sudah kadaluarsa. Silakan minta tautan reset baru.');

        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'kadaluarsa@annur.test']);
    }

    public function test_reset_password_konfirmasi_tidak_cocok_ditolak_422(): void
    {
        [$user, $plain] = $this->buatToken('konfirmasi@annur.test');

        $this->postJson('/api/reset-password', [
            'email' => 'konfirmasi@annur.test',
            'token' => $plain,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'berbeda123',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['password']);

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_reset_password_password_pendek_ditolak_422(): void
    {
        [$user, $plain] = $this->buatToken('pendek@annur.test');

        $this->postJson('/api/reset-password', [
            'email' => 'pendek@annur.test',
            'token' => $plain,
            'password' => 'abc',
            'password_confirmation' => 'abc',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['password']);

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_reset_password_menghapus_semua_token_sanctum_user(): void
    {
        [$user, $plain] = $this->buatToken('cabut@annur.test');
        $tokenLama = $user->createToken('uji')->plainTextToken;

        $login = $this->postJson('/api/reset-password', [
            'email' => 'cabut@annur.test',
            'token' => $plain,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $login->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Token lama tidak bisa dipakai lagi.
        $this->withToken($tokenLama)->getJson('/api/me')->assertStatus(401);
    }

    public function test_reset_password_login_dengan_kata_sandi_baru_berhasil(): void
    {
        [$user, $plain] = $this->buatToken('loginbaru@annur.test');

        $this->postJson('/api/reset-password', [
            'email' => 'loginbaru@annur.test',
            'token' => $plain,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertOk();

        $this->postJson('/api/login', [
            'email' => 'loginbaru@annur.test',
            'password' => 'passwordbaru123',
        ])->assertOk();
    }
}
