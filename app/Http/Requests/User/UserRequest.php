<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/users dan PUT/PATCH /api/users/{user} (Issue #9).
 *
 * PUT  : name, email, password wajib (penggantian penuh).
 * PATCH: hanya field yang dikirim yang divalidasi & diubah.
 *
 * Password disimpan mentah di sini; hashing dilakukan oleh cast
 * 'hashed' pada App\Models\User, jadi controller tinggal meneruskan
 * hasil validated().
 */
class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $partial = $this->isMethod('patch');
        $required = $partial ? 'sometimes' : 'required';

        return [
            'name' => [$required, 'string', 'max:100'],
            'email' => [$required, 'string', 'email:rfc', 'max:150',
                Rule::unique('users', 'email')->ignore($this->route('user'))],
            'password' => [$required, 'string', 'min:8'],
            'role' => ['sometimes', Rule::in(User::ROLES)],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id', function ($attribute, $value, $fail): void {
                // Kasir harus punya cabang tempat bertugas; Owner boleh NULL (kantor pusat).
                $role = $this->input('role', User::ROLE_KASIR);
                if ($role === User::ROLE_KASIR && $this->isMethod('post') && empty($value)) {
                    $fail('Kasir harus ditempatkan pada satu cabang.');
                }
            }],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama user wajib diisi.',
            'name.max' => 'Nama user maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.max' => 'Email maksimal 150 karakter.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.in' => 'Role hanya boleh owner atau kasir.',
            'branch_id.exists' => 'Cabang yang dipilih tidak ditemukan.',
            'branch_id.integer' => 'Cabang harus berupa angka ID.',
            'is_active.boolean' => 'Status aktif harus benar atau salah.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $clean = [];

        foreach (['name', 'email'] as $field) {
            if ($this->has($field)) {
                $trimmed = trim((string) $this->input($field));
                $clean[$field] = $trimmed === '' ? null : $trimmed;
            }
        }

        if ($this->has('email')) {
            $clean['email'] = isset($clean['email']) ? strtolower($clean['email']) : null;
        }

        if ($this->has('password')) {
            // Password kosong dianggap "tidak diisi" supaya PATCH tanpa
            // ganti password tidak gagal validasi.
            $raw = (string) $this->input('password');
            if ($raw === '') {
                $this->request->remove('password');
            }
        }

        if ($this->has('is_active')) {
            $clean['is_active'] = filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($this->has('branch_id') && $this->input('branch_id') === '') {
            $clean['branch_id'] = null;
        }

        $this->merge($clean);
    }
}
