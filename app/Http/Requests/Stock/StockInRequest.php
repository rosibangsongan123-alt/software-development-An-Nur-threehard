<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/stock-mutations/in (Issue #27 — Stok Masuk API).
 *
 * Field yang dikirim FE (view owner/stok_masuk):
 *   tanggal     -> tanggal barang masuk, default hari ini
 *   varian_id   -> product_variants.id
 *   jumlah      -> berapa unit yang masuk
 *   supplier    -> nama supplier / nomor PO (opsional)
 *   catatan     -> keterangan tambahan (opsional)
 *
 * Nama API (product_variant_id / quantity / occurred_at / description) juga
 * diterima, di-normalisasi ke nama FE di prepareForValidation supaya satu
 * endpoint bisa dipakai dua-duanya (pola yang sama dengan StockOutRequest).
 */
class StockInRequest extends FormRequest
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
            'jumlah' => ['required', 'integer', 'min:1', 'max:999999'],
            'supplier' => ['nullable', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:500'],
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
            'jumlah.required' => 'Jumlah masuk wajib diisi.',
            'jumlah.integer' => 'Jumlah masuk harus angka utuh.',
            'jumlah.min' => 'Jumlah masuk minimal 1.',
            'jumlah.max' => 'Jumlah masuk maksimal 999.999.',
            'supplier.max' => 'Nama supplier maksimal 120 karakter.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
            'tanggal.date' => 'Tanggal masuk tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Alias nama field versi API -> nama FE.
        $aliases = [
            'varian_id' => ['product_variant_id', 'variant_id'],
            'jumlah' => ['quantity'],
            'supplier' => ['supplier_name', 'source'],
            'catatan' => ['keterangan', 'description', 'note'],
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

        foreach (['varian_id', 'jumlah'] as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                $this->offsetSet($field, is_numeric($value) ? (int) $value : $value);
            }
        }

        // String kosong -> null, supaya kolom tidak terisi spasi kosong.
        foreach (['supplier', 'catatan'] as $field) {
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
