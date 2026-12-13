<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Auth API (Issue #6): POST /api/login, POST /api/logout, GET /api/me.
 *
 * Token memakai Laravel Sanctum (personal access token, tipe Bearer).
 * Semua respons berbentuk JSON dengan envelope:
 *   { success: bool, message: string, data?: array, errors?: array }
 */
class AuthController extends Controller
{
    /**
     * Umur token: 1 hari, atau 30 hari jika FE mengirim remember=true.
     */
    private const TOKEN_TTL_DAYS = 1;

    private const TOKEN_TTL_REMEMBER_DAYS = 30;

    /** Umur token reset password (menit). Sama dengan config auth.passwords.users.expire (Issue #57/#60). */
    private const PASSWORD_RESET_TTL_MINUTES = 60;

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->validated('email'))->first();

        // Balasan sama untuk email tidak terdaftar dan password salah,
        // supaya tidak memudahkan penebakan akun mana yang ada di database.
        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return $this->error(
                message: 'Email atau password salah.',
                errors: ['email' => ['Email atau password salah.']],
                status: 401,
            );
        }

        if (! $user->is_active) {
            return $this->error(
                message: 'Akun ini sedang dinonaktifkan. Hubungi Owner.',
                errors: ['email' => ['Akun dinonaktifkan.']],
                status: 403,
            );
        }

        $ttlDays = $request->boolean('remember')
            ? self::TOKEN_TTL_REMEMBER_DAYS
            : self::TOKEN_TTL_DAYS;

        $expiresAt = now()->addDays($ttlDays);

        $token = $user->createToken(
            name: $this->tokenName((string) $request->userAgent()),
            abilities: ['*'],
            expiresAt: $expiresAt,
        )->plainTextToken;

        return $this->success(
            message: 'Login berhasil.',
            data: [
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt->toIso8601String(),
            ],
            status: 200,
        );
    }

    /**
     * Menghapus token yang sedang dipakai. Device lain tidak terpengaruh.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(message: 'Logout berhasil.');
    }

    /**
     * Data user untuk token aktif. Dipakai FE untuk cek sesi saat halaman dibuka.
     */
    public function me(Request $request): JsonResponse
    {
        return $this->success(
            message: 'Data user berhasil diambil.',
            data: ['user' => new UserResource($request->user())],
        );
    }

    /**
     * POST /api/forgot-password — buat token reset & kirim email (Issue #57/#59).
     *
     * Balasan selalu sama (email terdaftar atau tidak) supaya tidak membocorkan
     * akun mana yang ada. Token disimpan HASH di `password_reset_tokens`
     * (tabel bawaan Laravel, PK email) dan berlaku PASSWORD_RESET_TTL_MINUTES.
     * Token plaintext hanya dikirim lewat email.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            $plainToken = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            // Development fallback: lokal tanpa SMTP/App Password cukup
            // kembalikan URL reset di response. Di production tetap kirim email.
            if (config('app.env') === 'local') {
                $resetUrl = url('/reset-sandi?email='.urlencode($email).'&token='.urlencode($plainToken));
            } else {
                $user->notify(new ResetPasswordNotification($plainToken, $email));
            }
        }

        $data = ['email' => $email];
        if (isset($resetUrl)) {
            $data['reset_url'] = $resetUrl;
            $data['token'] = $plainToken;
        }

        return $this->success(
            message: 'Jika email terdaftar, tautan reset kata sandi telah dikirim ke email Anda.',
            data: $data,
        );
    }

    /**
     * POST /api/reset-password — verifikasi token lalu ganti kata sandi (Issue #57/#60).
     *
     * Token salah / kadaluarsa dibalas 422 dengan pesan berbeda supaya jelas
     * bedanya data salah vs token basi. Password disimpan hashed + salinan
     * polosnya ikut diperbarui (pola UserController). Token terpakai dihapus
     * dan semua token Sanctum user dicabut paksa (login ulang di semua device).
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $data = $request->validated();
        $email = $data['email'];

        $user = User::query()->where('email', $email)->first();
        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        if ($user === null || $row === null || ! Hash::check($data['token'], $row->token)) {
            throw ValidationException::withMessages([
                'token' => ['Token reset tidak valid. Periksa kembali email Anda atau minta tautan baru.'],
            ]);
        }

        $created = \Illuminate\Support\Carbon::parse($row->created_at);
        if ($created->addMinutes(self::PASSWORD_RESET_TTL_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            throw ValidationException::withMessages([
                'token' => ['Token reset sudah kadaluarsa. Silakan minta tautan reset baru.'],
            ]);
        }

        $user->update([
            'password' => $data['password'],
            'password_plain' => $data['password'],
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        $user->tokens()->delete();

        return $this->success(
            message: 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru.',
            data: ['email' => $email],
        );
    }

    /**
     * Nama token dari User-Agent, dipotong manual pakai substr supaya tidak
     * bergantung fungsi mbstring (kadang tidak aktif di PHP server XAMPP).
     */
    private function tokenName(string $userAgent): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $userAgent)) ?: 'unknown';

        return 'api-'.substr($clean, 0, 60);
    }

    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function error(string $message, array $errors = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
