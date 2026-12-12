<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi endpoint POST /api/reset-password (Issue #57).
 *
 * Nama field disamakan dengan form FE: email, token,
 * new_password / password, confirm_password / password_confirmation.
 */
class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $password = $this->input('new_password', $this->input('password'));
        $confirmation = $this->input('confirm_password', $this->input('password_confirmation'));

        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'password' => $password,
            'password_confirmation' => $confirmation,
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'token.required' => 'Token reset wajib diisi.',
            'token.string' => 'Token reset tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.max' => 'Kata sandi baru maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok dengan kata sandi baru.',
        ];
    }
}
