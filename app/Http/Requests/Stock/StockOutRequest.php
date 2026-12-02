<?php

namespace App\Http\Requests\Stock;

use App\Models\StockMutation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/stock-mutations/out (Issue #26 — Stok Keluar API).
 *
 * Field yang dikirim FE (view owner/stok_keluar):
 *   tanggal      -> tanggal keluar, default hari ini
 *   varian_id    -> product_variants.id
 *   alasan       -> rusak | hilang | retur | sample
 *   jumlah       -> berapa unit yang keluar
 *   keterangan   -> alasan detail, WAJIB (aturan Issue #26)
 *
 * Nama API (product_variant_id / reason / quantity / occurred_at) juga diterima,
 * di-normalisasi ke nama FE di prepareForValidation supaya satu endpoint
 * bisa dipakai dua-duanya.
 */
class StockOutRequest extends FormRequest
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
        return [
            'varian_id' => ['required', 'integer', Rule::exists('product_variants', 'id')],
            'alasan' => ['required', 'string', Rule::in(StockMutation::OUT_REASONS)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999999'],
            // Inti aturan Issue #26: keterangan alasan tidak boleh kosong.
            'keterangan' => ['required', 'string', 'max:500'],
            'tanggal' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'varian_id.required' => 'Varian produk wajib dipilih.',
            'varian_id.exists' => 'Varian yang dipilih tidak ditemukan.',
            'alasan.required' => 'Alasan pengurangan stok wajib dipilih.',
            'alasan.in' => 'Alasan harus salah satu: rusak, hilang, retur, sample.',
            'jumlah.required' => 'Jumlah keluar wajib diisi.',
            'jumlah.integer' => 'Jumlah keluar harus angka utuh.',
            'jumlah.min' => 'Jumlah keluar minimal 1.',
            'jumlah.max' => 'Jumlah keluar maksimal 999.999.',
            'keterangan.required' => 'Keterangan alasan wajib diisi.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
            'tanggal.date' => 'Tanggal keluar tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Alias nama field versi API -> nama FE.
        $aliases = [
            'varian_id' => ['product_variant_id', 'variant_id'],
            'alasan' => ['reason'],
            'jumlah' => ['quantity'],
            'keterangan' => ['description', 'note'],
            'tanggal' => ['occurred_at'],
        ];

        foreach ($aliases as $target => $sources) {
            if ($this->has($target)) {
                continue;
            }
            foreach ($sources as $source) {
                if ($this->has($source)) {
                    $this->offsetSet($target, $this->input($source));
                    break;
                }
            }
        }

        if ($this->has('varian_id')) {
            $value = $this->input('varian_id');
            $this->offsetSet('varian_id', is_numeric($value) ? (int) $value : $value);
        }

        if ($this->has('jumlah')) {
            $value = $this->input('jumlah');
            $this->offsetSet('jumlah', is_numeric($value) ? (int) $value : $value);
        }

        if ($this->has('alasan')) {
            $this->offsetSet('alasan', strtolower(trim((string) $this->input('alasan'))));
        }

        foreach (['keterangan'] as $field) {
            if ($this->has($field)) {
                $trimmed = trim((string) $this->input($field));
                $this->offsetSet($field, $trimmed === '' ? null : $trimmed);
            }
        }

        // Tanggal kosong / tidak dikirim = hari ini.
        if (! $this->filled('tanggal')) {
            $this->offsetSet('tanggal', now()->toDateString());
        }
    }
}
