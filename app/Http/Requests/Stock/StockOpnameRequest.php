<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/stock-opname (Issue #28 — Stok Opname API).
 *
 * Body:
 *   tanggal -> tanggal opname, default hari ini (opsional)
 *   items   -> daftar varian yang diopname, minimal satu:
 *     - varian_id   (integer, wajib, harus ada di product_variants)
 *     - stok_fisik  (integer, wajib, minimal 0)
 *     - catatan     (string opsional, maksimal 500)
 *
 * Hasil opname per varian:
 *   selisih = stok_fisik - stok_sistem.
 *   Selisih positif  -> stok bertambah (lebih dari sistem).
 *   Selisih negatif  -> stok berkurang (kurang dari sistem).
 *   Selisih nol      -> stok tidak berubah, catatan tetap tidak dibuat.
 *
 * Semua varian diproses dalam satu DB transaksi (lock per varian) supaya
 * stok sistem dan catatan mutasi selalu tertulis bersamaan. Hanya Owner.
 *
 * Nama varian versi API (product_variant_id, fisik, keterangan, occurred_at)
 * juga diterima dan dinormalisasi di prepareForValidation.
 */
class StockOpnameRequest extends FormRequest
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
            'tanggal' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.varian_id' => ['required', 'integer', Rule::exists('product_variants', 'id')],
            'items.*.stok_fisik' => ['required', 'integer', 'min:0'],
            'items.*.catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Daftar varian yang diopname wajib diisi.',
            'items.array' => 'Data opname harus berupa daftar varian.',
            'items.min:1' => 'Minimal satu varian harus diopname.',
            'items.*.varian_id.required' => 'Varian produk wajib dipilih.',
            'items.*.varian_id.exists' => 'Varian yang dipilih tidak ditemukan.',
            'items.*.stok_fisik.required' => 'Stok fisik wajib diisi.',
            'items.*.stok_fisik.integer' => 'Stok fisik harus angka utuh.',
            'items.*.stok_fisik.min' => 'Stok fisik minimal 0.',
            'items.*.catatan.max' => 'Catatan maksimal 500 karakter.',
            'tanggal.date' => 'Tanggal opname tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Tanggal default = hari ini; terima alias occurred_at / tanggal_opname.
        if (!$this->filled('tanggal')) {
            $source = null;
            foreach (['occurred_at', 'tanggal_opname'] as $alias) {
                if ($this->filled($alias)) {
                    $source = $alias;
                    break;
                }
            }
            $this->offsetSet('tanggal', $source ? $this->input($source) : now()->toDateString());
        }

        $items = $this->input('items', []);
        if (!is_array($items)) {
            $items = [];
        }

        foreach ($items as $index => $item) {
            if (!is_array($item)) {
                continue;
            }

            // Alias varian_id.
            if (!isset($item['varian_id'])) {
                foreach (['product_variant_id', 'variant_id'] as $alias) {
                    if (isset($item[$alias])) {
                        $this->offsetSet('items.'.$index.'.varian_id', $item[$alias]);
                        break;
                    }
                }
            }

            // Alias stok_fisik.
            if (!isset($item['stok_fisik'])) {
                foreach (['fisik', 'stok', 'quantity', 'jumlah'] as $alias) {
                    if (isset($item[$alias])) {
                        $this->offsetSet('items.'.$index.'.stok_fisik', $item[$alias]);
                        break;
                    }
                }
            }

            // Alias catatan.
            if (!isset($item['catatan'])) {
                foreach (['keterangan', 'catatan_opname', 'notes', 'note'] as $alias) {
                    if (isset($item[$alias])) {
                        $this->offsetSet('items.'.$index.'.catatan', $item[$alias]);
                        break;
                    }
                }
            }

            // Nilai angka diubah menjadi integer.
            foreach (['varian_id', 'stok_fisik'] as $field) {
                if (isset($item[$field]) && is_numeric($item[$field])) {
                    $this->offsetSet('items.'.$index.'.'.$field, (int) $item[$field]);
                }
            }

            // String kosong di catatan menjadi null.
            if (isset($item['catatan']) && trim((string) $item['catatan']) === '') {
                $this->offsetSet('items.'.$index.'.catatan', null);
            }
        }
    }
}
